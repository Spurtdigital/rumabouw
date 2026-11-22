<?php
/**
 * Kleine markup-helpers die op meerdere plekken terugkomen.
 */

/**
 * Eyebrow-label met beeldmerk (bijv. "■ PROJECTEN").
 *
 * @param string $text      Tekst van het label; leeg = niets tonen.
 * @param string $class     Element-class van het blok (bijv. 'projects__eyebrow').
 * @param string $utilities Extra utility-classes (bijv. 'text-secondary').
 */
function creators_eyebrow( $text, $class = '', $utilities = '' ) {
    if ( ! $text ) {
        return;
    }
    $classes = trim( "{$class} eyebrow d-inline-flex align-items-center font-monospace small text-uppercase {$utilities}" );
    printf( '<span class="%s">%s</span>', esc_attr( $classes ), esc_html( $text ) );
}

/**
 * Telefoonnummer opgeschoond voor een tel:-link.
 */
function creators_tel( $phone ) {
    return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/**
 * Bedrijfsadres uit Thema opties → Bedrijfsgegevens (geëscaped).
 *
 * @param string $glue Scheiding tussen straat en postcode/plaats, bijv. '<br>' of ', '.
 */
function creators_address( $glue = '<br>' ) {
    $company = get_field( 'company', 'option' ) ?: [];
    $lines   = array_filter( [
        $company['street'] ?? '',
        trim( ( $company['postcode'] ?? '' ) . ' ' . ( $company['city'] ?? '' ) ),
    ] );
    return implode( $glue, array_map( 'esc_html', $lines ) );
}
