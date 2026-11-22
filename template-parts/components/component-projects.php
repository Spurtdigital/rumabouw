<?php
// Projectenslider. Args: eyebrow, title, link, dark (donkere variant),
// posts (vaste selectie ID's), random (willekeurige volgorde), class (extra classes op de section)
$projects_query = new WP_Query( [
    'post_type'      => 'project',
    'posts_per_page' => -1,
    'no_found_rows'  => true,
    'post__in'       => $args['posts'] ?? [] ?: null,
    'orderby'        => ! empty( $args['posts'] ) ? 'post__in' : ( ! empty( $args['random'] ) ? 'rand' : '' ),
] );
if ( ! $projects_query->have_posts() ) {
    return;
}
?>
<section class="projects <?php echo ! empty( $args['dark'] ) ? 'projects--dark text-white' : 'bg-light text-primary'; ?> overflow-hidden <?php echo esc_attr( $args['class'] ?? '' ); ?>">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between gap-4">
            <div>
                <?php creators_eyebrow( $args['eyebrow'] ?? '' ?: __( 'Projecten', 'creators' ), 'projects__eyebrow' ); ?>
                <h2 class="projects__title display-6 mb-0"><?php echo esc_html( $args['title'] ?? '' ); ?></h2>
            </div>
            <div class="projects__nav d-flex align-items-center flex-shrink-0">
                <span class="projects__count font-monospace small js-projects-count"></span>
                <button type="button" class="round-button rounded-circle js-projects-prev" aria-label="<?php esc_attr_e( 'Vorige projecten', 'creators' ); ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
                <button type="button" class="round-button round-button--red rounded-circle js-projects-next" aria-label="<?php esc_attr_e( 'Volgende projecten', 'creators' ); ?>"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </div>
        </div>

        <div class="projects__slider swiper js-projects-slider">
            <div class="swiper-wrapper">
                <?php while ( $projects_query->have_posts() ) : $projects_query->the_post(); ?>
                    <div class="projects__slide swiper-slide">
                        <?php get_template_part( 'template-parts/blocks/block', 'project' ); ?>
                    </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>

        <div class="projects__footer d-flex align-items-center">
            <div class="projects__progress flex-grow-1"><span class="js-projects-progress"></span></div>
            <?php if ( ! empty( $args['link']['url'] ) ) : ?>
                <a href="<?php echo esc_url( $args['link']['url'] ); ?>" class="projects__more link-arrow d-inline-flex align-items-center small" target="<?php echo esc_attr( $args['link']['target'] ?: '_self' ); ?>">
                    <?php echo esc_html( $args['link']['title'] ); ?>
                    <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
