<?php /* Template Name: Archive - Projecten */ get_header(); ?>

<?php get_template_part( 'template-parts/components/component', 'page-hero' ); ?>

<?php
$projects_query = new WP_Query( [
    'post_type'      => 'project',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'no_found_rows'  => true,
] );

// Alleen diensten tonen die aan minstens één project gekoppeld zijn
$service_ids = [];
foreach ( $projects_query->posts as $project ) {
    $service_ids = array_merge( $service_ids, get_field( 'details', $project->ID )['services'] ?? [] ?: [] );
}
$service_ids = array_unique( $service_ids );
?>
<section class="projects-overview js-filter" data-limit="12" data-large="2" data-label="project|projecten">
    <div class="container">
        <div class="filter__bar d-flex flex-wrap align-items-center justify-content-between">
            <div class="filter__buttons d-flex flex-wrap" role="group" aria-label="<?php esc_attr_e( 'Filter op dienst', 'creators' ); ?>">
                <button type="button" class="filter__button small is-active js-filter-button" data-filter="all"><?php esc_html_e( 'Alle projecten', 'creators' ); ?></button>
                <?php foreach ( $service_ids as $service_id ) : ?>
                    <button type="button" class="filter__button small js-filter-button" data-filter="dienst-<?php echo esc_attr( $service_id ); ?>"><?php echo esc_html( get_the_title( $service_id ) ); ?></button>
                <?php endforeach; ?>
            </div>
            <span class="filter__count font-monospace small text-uppercase js-filter-count"><?php echo esc_html( sprintf( _n( '%d project', '%d projecten', $projects_query->post_count, 'creators' ), $projects_query->post_count ) ); ?></span>
        </div>

        <div class="projects-overview__grid">
            <?php while ( $projects_query->have_posts() ) : $projects_query->the_post(); ?>
                <?php $services = get_field( 'details' )['services'] ?? [] ?: []; ?>
                <div class="projects-overview__item js-filter-item" data-categories="<?php echo esc_attr( implode( ' ', array_map( fn( $id ) => 'dienst-' . $id, $services ) ) ); ?>">
                    <?php get_template_part( 'template-parts/blocks/block', 'project' ); ?>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>

        <p class="filter__empty js-filter-empty" hidden><?php esc_html_e( 'Er zijn nog geen projecten voor deze dienst.', 'creators' ); ?></p>

        <div class="filter__more text-center">
            <button type="button" class="btn btn-primary js-filter-more" hidden><?php esc_html_e( 'Meer projecten', 'creators' ); ?></button>
        </div>
    </div>
</section>

<?php get_footer(); ?>
