<?php
// Dienstkaart (oplossingen): foto, titel met pijl en korte tekst. Args: post, wide (16:9 foto)
$post_id = $args['post'] ?? get_the_ID();
// Intro-tekst, anders het excerpt zonder lege &nbsp;'s uit de editor (te kort = geen tekst)
$text    = ( get_field( 'intro', $post_id )['text'] ?? '' ) ?: trim( preg_replace( '/(&nbsp;|\s)+/u', ' ', get_the_excerpt( $post_id ) ) );
$text    = mb_strlen( $text ) > 20 ? wp_trim_words( $text, 14 ) : '';
?>
<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="block-service<?php echo ! empty( $args['wide'] ) ? ' block-service--wide' : ''; ?> d-flex flex-column h-100">
    <span class="block-service__media d-block overflow-hidden">
        <?php echo get_the_post_thumbnail( $post_id, 'large', [ 'class' => 'block-service__image', 'sizes' => '(min-width: 992px) 300px, (min-width: 768px) 50vw, 100vw' ] ); ?>
    </span>
    <span class="block-service__body d-block">
        <span class="block-service__title d-flex align-items-center justify-content-between gap-3 fs-5 fw-semibold">
            <?php echo esc_html( get_the_title( $post_id ) ); ?>
            <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
        </span>
        <?php if ( $text ) : ?>
            <span class="block-service__text d-block small"><?php echo esc_html( $text ); ?></span>
        <?php endif; ?>
    </span>
</a>
