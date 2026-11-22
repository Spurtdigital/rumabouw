<?php
/**
 * Eenmalige ACF-migratie: Nederlandse veldnamen naar Engels (zie AGENTS.md).
 *
 * Gebruik na het deployen van het thema:
 *   wp creators migrate-fields --dry-run   (alleen tellen)
 *   wp creators migrate-fields
 *
 * Idempotent: een tweede run vindt niets meer om te hernoemen.
 */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    return;
}

WP_CLI::add_command( 'creators migrate-fields', function ( $args, $assoc_args ) {
    global $wpdb;
    $dry_run = ! empty( $assoc_args['dry-run'] );

    // Contentbuilder: layoutnamen en subvelden
    $layouts = [
        'layout01' => 'text',
        'layout02' => 'media',
        'layout03' => 'form',
        'layout04' => 'quote',
        'layout05' => 'buttons',
        'layout06' => 'gallery',
        'layout07' => 'faq',
        'layout08' => 'posts',
        'layout09' => 'split',
        'layout10' => 'grid',
    ];
    $sub_fields = [
        'tekstvlak'            => 'text',
        'afbeelding'           => 'image',
        'afbeeldingen'         => 'images',
        'omschrijving'         => 'text',
        'video_link'           => 'video_url',
        'formulier'            => 'form',
        'button_tekst'         => 'label',
        'button_link'          => 'link',
        'titel_faq'            => 'title',
        'faq'                  => 'items',
        'titel'                => 'title',
        'tekst'                => 'text',
        'berichten_of_paginas' => 'posts',
        'positie'              => 'position',
        'weergave'             => 'style',
    ];

    // Post meta: [ oude sleutel (regex) => callback voor nieuwe sleutel ]
    $rename_builder_key = function ( $key ) use ( $sub_fields ) {
        $prefix = '_' === $key[0] ? '_' : '';
        $parts  = preg_split( '/_(\d+)_/', ltrim( $key, '_' ), -1, PREG_SPLIT_DELIM_CAPTURE );
        foreach ( $parts as $i => $part ) {
            if ( 0 === $i ) {
                $parts[ $i ] = 'builder';
            } elseif ( 0 === $i % 2 ) {
                $parts[ $i ] = $sub_fields[ $part ] ?? $part;
            }
        }
        $new = $parts[0];
        for ( $i = 1; $i < count( $parts ); $i += 2 ) {
            $new .= '_' . $parts[ $i ] . '_' . $parts[ $i + 1 ];
        }
        return $prefix . $new;
    };

    $count = [ 'meta' => 0, 'layouts' => 0, 'values' => 0, 'options' => 0 ];

    // 1. Contentbuilder-meta hernoemen (incl. revisies)
    $rows = $wpdb->get_results( "SELECT meta_id, post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key LIKE 'contentbuilder%' OR meta_key LIKE '\_contentbuilder%'" );
    foreach ( $rows as $row ) {
        $new_key = $rename_builder_key( $row->meta_key );
        $value   = $row->meta_value;

        // Lijst met layoutnamen in de hoofdwaarde
        if ( 'builder' === $new_key ) {
            $list = maybe_unserialize( $value );
            if ( is_array( $list ) ) {
                $list  = array_map( fn( $name ) => $layouts[ $name ] ?? $name, $list );
                $value = maybe_serialize( $list );
                $count['layouts']++;
            }
        }

        // Keuzewaarden van 'positie'
        if ( preg_match( '/^builder_\d+_position$/', $new_key ) && isset( [ 'links' => 1, 'rechts' => 1 ][ $value ] ) ) {
            $value = 'links' === $value ? 'left' : 'right';
            $count['values']++;
        }

        $count['meta']++;
        if ( ! $dry_run ) {
            $wpdb->update( $wpdb->postmeta, [ 'meta_key' => $new_key, 'meta_value' => $value ], [ 'meta_id' => $row->meta_id ] );
        }
    }

    // 2. Intro opties: titel/tekst naar de groep 'intro'
    foreach ( [ 'titel' => 'intro_title', 'tekst' => 'intro_text', '_titel' => '_intro_title', '_tekst' => '_intro_text' ] as $old => $new ) {
        $found = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = %s", $old ) );
        $count['meta'] += $found;
        if ( $found && ! $dry_run ) {
            $wpdb->update( $wpdb->postmeta, [ 'meta_key' => $new ], [ 'meta_key' => $old ] );
        }
    }

    // 2b. Contactpagina: eigen hero-groep naar Intro opties (titel en tekst; de afbeelding is de uitgelichte afbeelding)
    $contact_ids = get_posts( [ 'post_type' => 'page', 'meta_key' => '_wp_page_template', 'meta_value' => 'page-contact.php', 'fields' => 'ids', 'numberposts' => -1, 'post_status' => 'any' ] );
    foreach ( $contact_ids as $contact_id ) {
        foreach ( [ 'title' => 'field_605fa1a35c9e7', 'text' => 'field_605fa1b15c9e8' ] as $name => $field_key ) {
            $value = get_post_meta( $contact_id, "hero_{$name}", true );
            // De hero-waarden stonden zichtbaar op de pagina en gaan dus voor op oude titel/tekst
            if ( '' === $value ) {
                continue;
            }
            $count['meta']++;
            if ( ! $dry_run ) {
                update_post_meta( $contact_id, "intro_{$name}", $value );
                update_post_meta( $contact_id, "_intro_{$name}", $field_key );
            }
        }
        $hero_image = get_post_meta( $contact_id, 'hero_image', true );
        if ( $hero_image && ! has_post_thumbnail( $contact_id ) && ! $dry_run ) {
            set_post_thumbnail( $contact_id, $hero_image );
        }
        if ( ! $dry_run ) {
            foreach ( [ 'hero', 'hero_title', 'hero_text', 'hero_image' ] as $old ) {
                delete_post_meta( $contact_id, $old );
                delete_post_meta( $contact_id, "_{$old}" );
            }
        }
    }

    // 2c. Groepsreferentie '_intro' toevoegen waar de groep nooit is opgeslagen (anders kan get_field( 'intro' ) hem niet vinden)
    $missing = $wpdb->get_col( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key IN ( 'intro_title', 'intro_text' ) AND post_id NOT IN ( SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_intro' )" );
    foreach ( $missing as $missing_id ) {
        $count['meta']++;
        if ( ! $dry_run ) {
            add_metadata( 'post', $missing_id, 'intro', '', true );
            add_metadata( 'post', $missing_id, '_intro', 'field_674c000001', true );
        }
    }

    // 3. Thema opties: losse adresvelden naar de groep 'company'
    $options = [
        'algemeen_straatnaam' => [ 'company_street', 'field_673f0a0000001' ],
        'algemeen_postcode'   => [ 'company_postcode', 'field_673f0a0000002' ],
        'algemeen_plaats'     => [ 'company_city', 'field_673f0a0000003' ],
        'algemeen_mailadres'  => [ 'company_email', 'field_673f0a0000004' ],
    ];
    foreach ( $options as $old => [ $new, $field_key ] ) {
        $value = get_option( "options_{$old}", null );
        if ( null === $value ) {
            continue;
        }
        $count['options']++;
        if ( ! $dry_run ) {
            update_option( "options_{$new}", $value, false );
            update_option( "_options_{$new}", $field_key, false );
            delete_option( "options_{$old}" );
            delete_option( "_options_{$old}" );
        }
    }

    if ( ! $dry_run ) {
        wp_cache_flush();
    }

    WP_CLI::success( sprintf(
        '%s%d meta-rijen, %d layoutlijsten, %d keuzewaarden, %d opties.',
        $dry_run ? '[dry-run] ' : '',
        $count['meta'],
        $count['layouts'],
        $count['values'],
        $count['options']
    ) );
}, [ 'shortdesc' => 'Hernoemt Nederlandse ACF-veldnamen naar Engels.' ] );
