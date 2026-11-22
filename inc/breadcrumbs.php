<?php
/**
 * Yoast breadcrumbs: nette markup, "/" als scheidingsteken en ontbrekende tussenstappen.
 */

// Kruimelpad tonen als <nav>
function creators_breadcrumbs( $class = '' ) {
    if ( ! function_exists( 'yoast_breadcrumb' ) || is_front_page() ) {
        return;
    }
    $crumbs = yoast_breadcrumb( '', '', false );
    if ( $crumbs ) {
        printf( '<nav class="breadcrumbs %s font-monospace small text-uppercase" aria-label="%s">%s</nav>', esc_attr( $class ), esc_attr__( 'Kruimelpad', 'creators' ), $crumbs );
    }
}

add_filter( 'wpseo_breadcrumb_separator', fn() => '<span class="breadcrumbs__separator" aria-hidden="true">/</span>' );

// Berichten, projecten en diensten: de overzichtspagina als tussenstap (Home / Nieuws / Titel)
add_filter( 'wpseo_breadcrumb_links', function ( $links ) {
    $parents = [ 'post' => 'nieuws', 'project' => 'projecten', 'oplossingen' => 'oplossingen' ];
    $page    = is_singular( array_keys( $parents ) ) ? get_page_by_path( $parents[ get_post_type() ] ) : null;
    if ( $page && ! in_array( get_permalink( $page ), array_column( $links, 'url' ), true ) ) {
        array_splice( $links, 1, 0, [ [
            'url'  => get_permalink( $page ),
            'text' => get_post_meta( $page->ID, '_yoast_wpseo_bctitle', true ) ?: get_the_title( $page ),
        ] ] );
    }
    return $links;
} );
