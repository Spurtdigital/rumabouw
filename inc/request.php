<?php
/**
 * Verwerking van het aanvraagformulier op de contactpagina (component-request.php).
 */

add_action( 'admin_post_rumabouw_request', 'creators_handle_request' );
add_action( 'admin_post_nopriv_rumabouw_request', 'creators_handle_request' );

function creators_handle_request() {
    $referer = wp_get_referer() ?: home_url( '/' );
    $back    = static function ( $status ) use ( $referer ) {
        wp_safe_redirect( add_query_arg( 'aanvraag', $status, remove_query_arg( 'aanvraag', $referer ) ) . '#aanvraag' );
        exit;
    };

    if ( ! wp_verify_nonce( $_POST['request_nonce'] ?? '', 'rumabouw_request' ) ) {
        $back( 'fout' );
    }

    // Spam: honeypot ingevuld → doen alsof het gelukt is
    if ( ! empty( $_POST['website'] ) ) {
        $back( 'verzonden' );
    }

    $data = [
        'type'        => 'contact' === ( $_POST['type'] ?? '' ) ? 'contact' : 'plan',
        'name'        => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
        'email'       => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
        'phone'       => sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ),
        'services'    => array_map( 'sanitize_text_field', wp_unslash( (array) ( $_POST['services'] ?? [] ) ) ),
        'location'    => sanitize_text_field( wp_unslash( $_POST['location'] ?? '' ) ),
        'start'       => sanitize_text_field( wp_unslash( $_POST['start'] ?? '' ) ),
        'description' => sanitize_textarea_field( wp_unslash( $_POST['description'] ?? '' ) ),
        'meeting'     => sanitize_text_field( wp_unslash( $_POST['meeting'] ?? '' ) ),
        'moment'      => sanitize_text_field( wp_unslash( $_POST['moment'] ?? '' ) ),
    ];

    if ( ! $data['name'] || ! is_email( $data['email'] ) ) {
        $back( 'fout' );
    }

    $rows = 'plan' === $data['type']
        ? [
            'Wat wil je laten doen?' => implode( ', ', $data['services'] ),
            'Plaats van het project' => $data['location'],
            'Start'                  => $data['start'],
            'Omschrijving'           => $data['description'],
            'Kennismaken'            => $data['meeting'],
            'Voorkeursmoment'        => $data['moment'],
            'Naam'                   => $data['name'],
            'E-mailadres'            => $data['email'],
            'Telefoonnummer'         => $data['phone'],
        ]
        : [
            'Naam'           => $data['name'],
            'E-mailadres'    => $data['email'],
            'Telefoonnummer' => $data['phone'],
            'Bericht'        => $data['description'],
        ];

    $body = '';
    foreach ( $rows as $label => $value ) {
        $body .= $label . ': ' . ( '' !== $value ? $value : '-' ) . "\n";
    }

    $page_id = url_to_postid( $referer );
    $to      = ( $page_id ? ( get_field( 'form', $page_id )['email'] ?? '' ) : '' ) ?: ( get_field( 'company', 'option' )['email'] ?? '' ) ?: get_option( 'admin_email' );
    $subject = 'plan' === $data['type'] ? 'Nieuwe kennismakingsaanvraag van ' . $data['name'] : 'Nieuw contactbericht van ' . $data['name'];
    $headers = [ 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' ];

    $back( wp_mail( $to, $subject, $body, $headers ) ? 'verzonden' : 'fout' );
}
