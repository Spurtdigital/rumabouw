<?php get_header(); ?>

<?php
get_template_part( 'template-parts/components/component', 'page-hero', [
    'eyebrow'  => __( 'Foutcode 404', 'creators' ),
    'title'    => __( 'Deze pagina bestaat niet (meer)', 'creators' ),
    'text'     => __( 'Misschien is de pagina verhuisd of klopt de link niet helemaal. Geen zorgen: hieronder vind je de weg terug, of neem direct contact met ons op.', 'creators' ),
    'image'    => 0,
    'buttons'  => [
        [ 'title' => __( 'Naar de homepage', 'creators' ), 'url' => home_url( '/' ), 'target' => '' ],
        [ 'title' => __( 'Bekijk projecten', 'creators' ), 'url' => get_post_type_archive_link( 'project' ) ?: home_url( '/projecten/' ), 'target' => '' ],
    ],
    'contacts' => true,
] );
?>

<?php
get_template_part( 'template-parts/components/component', 'services', [
    'eyebrow' => __( 'Verder kijken', 'creators' ),
    'title'   => __( 'Misschien zoek je dit', 'creators' ),
    'link'    => [ 'title' => __( 'Alle diensten', 'creators' ), 'url' => home_url( '/oplossingen/' ), 'target' => '' ],
    'class'   => 'services--page',
] );
?>

<?php get_footer(); ?>
