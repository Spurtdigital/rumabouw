<?php
/**
 * Nieuwskaart: foto met label, titel, korte tekst en link.
 * Args (allemaal optioneel): post, label, title, text, button, highlight, featured (groot, naast elkaar).
 */
$post_id = $args['post'] ?? get_the_ID();
$label   = $args['label'] ?? '' ?: ( get_the_category( $post_id )[0]->name ?? '' );
$featured = ! empty( $args['featured'] );
$text    = $args['text'] ?? '' ?: wp_trim_words( get_the_excerpt( $post_id ), $featured ? 40 : 22 );
?>
<article class="block-post<?php echo $featured ? ' block-post--featured' : ''; ?> position-relative">
    <div class="block-post__media position-relative overflow-hidden">
        <?php echo get_the_post_thumbnail( $post_id, 'full', [ 'class' => 'block-post__image', 'sizes' => $featured ? '(min-width: 992px) 700px, 100vw' : '(min-width: 992px) 400px, 100vw' ] ); ?>
        <?php if ( $label ) : ?>
            <span class="block-label<?php echo ! empty( $args['highlight'] ) ? ' block-label--highlight' : ''; ?> position-absolute font-monospace fw-semibold text-uppercase"><?php echo esc_html( $label ); ?></span>
        <?php endif; ?>
    </div>
    <div class="block-post__body">
        <?php if ( $featured ) : ?>
            <span class="block-post__date d-block font-monospace small text-uppercase"><?php echo esc_html( get_the_date( 'j F Y', $post_id ) ); ?></span>
        <?php endif; ?>
        <h3 class="block-post__title <?php echo $featured ? 'display-3' : 'fs-5 fw-semibold'; ?>"><?php echo esc_html( $args['title'] ?? '' ?: get_the_title( $post_id ) ); ?></h3>
        <?php if ( $text ) : ?>
            <p class="block-post__text"><?php echo esc_html( $text ); ?></p>
        <?php endif; ?>
        <a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="block-post__link link-arrow link-arrow--plain stretched-link d-inline-flex align-items-center small fw-semibold">
            <?php echo esc_html( $args['button'] ?? '' ?: __( 'Lees meer', 'creators' ) ); ?>
            <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
        </a>
    </div>
</article>
