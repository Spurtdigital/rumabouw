<?php
/**
 * Dienstkaarten met kop en link. Args: eyebrow, title, link, posts (ID's; leeg = 4 willekeurige diensten
 * behalve de huidige pagina), class (extra classes op de section).
 */
$service_ids = $args['posts'] ?? [] ?: get_posts( [
    'post_type'      => 'oplossingen',
    'posts_per_page' => 4,
    'orderby'        => 'rand',
    'post__not_in'   => is_singular() ? [ get_the_ID() ] : [],
    'fields'         => 'ids',
] );

if ( ! $service_ids ) {
    return;
}
?>
<section class="services <?php echo esc_attr( $args['class'] ?? '' ); ?>">
    <div class="container">
        <div class="services__head d-flex flex-wrap align-items-end justify-content-between gap-3">
            <div>
                <?php creators_eyebrow( $args['eyebrow'] ?? '' ?: __( 'Diensten', 'creators' ), 'services__eyebrow' ); ?>
                <h2 class="display-6 mb-0"><?php echo esc_html( $args['title'] ?? '' ?: __( 'Wat we ook doen', 'creators' ) ); ?></h2>
            </div>
            <?php if ( ! empty( $args['link']['url'] ) ) : ?>
                <a href="<?php echo esc_url( $args['link']['url'] ); ?>" class="link-arrow d-inline-flex align-items-center small" target="<?php echo esc_attr( $args['link']['target'] ?: '_self' ); ?>">
                    <?php echo esc_html( $args['link']['title'] ); ?>
                    <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
        </div>
        <div class="services__items row g-3">
            <?php foreach ( $service_ids as $service_id ) : ?>
                <div class="col-sm-6 col-lg-3">
                    <?php get_template_part( 'template-parts/blocks/block', 'service', [ 'post' => $service_id ] ); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
