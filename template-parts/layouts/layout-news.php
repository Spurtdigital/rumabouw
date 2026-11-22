<?php
/**
 * Nieuwsoverzicht: filter op categorie, uitgelicht bericht en raster met "meer laden".
 * Filteren en meer laden gebeuren met JS; zonder JS staan alle berichten er.
 * Args: active (categorie-slug die vooraf geselecteerd is).
 */
$active     = $args['active'] ?? 'all';
$news_query = new WP_Query( [
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'no_found_rows'  => true,
] );
$categories = get_categories( [ 'hide_empty' => true ] );

if ( ! $news_query->have_posts() ) {
    return;
}
$featured_id = $news_query->posts[0]->ID;
?>
<section class="news js-filter" data-active="<?php echo esc_attr( $active ); ?>" data-limit="9" data-label="bericht|berichten">
    <div class="container">
        <div class="filter__bar d-flex flex-wrap align-items-center justify-content-between">
            <div class="filter__buttons d-flex flex-wrap" role="group" aria-label="<?php esc_attr_e( 'Filter op categorie', 'creators' ); ?>">
                <button type="button" class="filter__button small js-filter-button<?php echo 'all' === $active ? ' is-active' : ''; ?>" data-filter="all"><?php esc_html_e( 'Alles', 'creators' ); ?></button>
                <?php foreach ( $categories as $category ) : ?>
                    <button type="button" class="filter__button small js-filter-button<?php echo $active === $category->slug ? ' is-active' : ''; ?>" data-filter="<?php echo esc_attr( $category->slug ); ?>"><?php echo esc_html( $category->name ); ?></button>
                <?php endforeach; ?>
            </div>
            <span class="filter__count font-monospace small text-uppercase js-filter-count"><?php echo esc_html( sprintf( _n( '%d bericht', '%d berichten', $news_query->post_count, 'creators' ), $news_query->post_count ) ); ?></span>
        </div>

        <div class="news__featured js-filter-featured"<?php echo 'all' !== $active ? ' hidden' : ''; ?>>
            <?php get_template_part( 'template-parts/blocks/block', 'post', [ 'post' => $featured_id, 'featured' => true ] ); ?>
        </div>

        <div class="news__grid row gy-5">
            <?php while ( $news_query->have_posts() ) : $news_query->the_post(); ?>
                <div class="news__item col-md-6 col-lg-4 js-filter-item" data-categories="<?php echo esc_attr( implode( ' ', wp_list_pluck( get_the_category(), 'slug' ) ) ); ?>"<?php echo get_the_ID() === $featured_id ? ' data-featured' : ''; ?>>
                    <?php get_template_part( 'template-parts/blocks/block', 'post' ); ?>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>

        <p class="filter__empty js-filter-empty" hidden><?php esc_html_e( 'Er zijn nog geen berichten in deze categorie.', 'creators' ); ?></p>

        <div class="filter__more text-center">
            <button type="button" class="btn btn-primary js-filter-more" hidden><?php esc_html_e( 'Meer berichten', 'creators' ); ?></button>
        </div>
    </div>
</section>
