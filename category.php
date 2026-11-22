<?php get_header(); ?>

<?php
get_template_part( 'template-parts/components/component', 'page-hero', [
    'title'    => single_cat_title( '', false ),
    'text'     => wp_strip_all_tags( term_description() ),
    'image'    => 0,
    'buttons'  => [],
    'contacts' => false,
] );
?>

<?php get_template_part( 'template-parts/layouts/layout', 'news', [ 'active' => get_queried_object()->slug ?? 'all' ] ); ?>

<?php get_footer(); ?>
