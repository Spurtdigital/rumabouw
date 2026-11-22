<?php
/**
 * Projectkaart: foto + titel met pijl; plaats en jaar (Projectgegevens) als label linksboven.
 * Gebruikt voor projecten, diensten en pagina's.
 * Args: post (optioneel, standaard de huidige post).
 */
$post_id = $args['post'] ?? get_the_ID();
$details = get_field( 'details', $post_id ) ?: [];
$meta    = array_filter( [ $details['location'] ?? '', $details['year'] ?? '' ] );
?>
<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="block-project d-block">
    <span class="block-project__media d-block position-relative overflow-hidden">
        <?php echo get_the_post_thumbnail( $post_id, 'full', [ 'class' => 'block-project__image', 'sizes' => '(min-width: 992px) 400px, 80vw' ] ); ?>
        <?php if ( $meta ) : ?>
            <span class="block-label position-absolute font-monospace fw-semibold text-uppercase"><?php echo esc_html( implode( ' · ', $meta ) ); ?></span>
        <?php endif; ?>
    </span>
    <span class="block-project__title d-flex align-items-center justify-content-between gap-3 fs-4">
        <?php echo esc_html( get_the_title( $post_id ) ); ?>
        <i class="fa-solid fa-arrow-right fa-2xs" aria-hidden="true"></i>
    </span>
</a>
