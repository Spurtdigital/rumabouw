<?php
/**
 * Paginaheader. Standaard licht; de uitgelichte afbeelding kan als achtergrond of onder de titel.
 * Leest de velden van de huidige pagina (Intro opties → intro) tenzij args ze meegeven.
 * Args: title, text, eyebrow, image (ID), image_position (background|below|none), buttons (links), contacts (bool), stacked (bool), class.
 */
$intro    = ( get_field( 'intro' ) ?: [] ) + [ 'title' => '', 'text' => '', 'image' => '', 'contacts' => false, 'buttons' => [] ];
$title    = $args['title'] ?? '' ?: ( $intro['title'] ?: get_the_title() );
$text     = $args['text'] ?? $intro['text'];
$image    = $args['image'] ?? get_post_thumbnail_id();
$position = $image ? ( $args['image_position'] ?? ( $intro['image'] ?? '' ?: 'background' ) ) : 'none';
$buttons  = array_filter( $args['buttons'] ?? array_column( $intro['buttons'] ?: [], 'link' ), fn( $link ) => ! empty( $link['url'] ) );
$contacts = $args['contacts'] ?? ! empty( $intro['contacts'] );
$is_dark  = 'background' === $position;
?>
<section class="page-hero page-hero--<?php echo esc_attr( $position ); ?> <?php echo $is_dark ? 'text-white' : ( 'below' === $position ? 'text-primary' : 'bg-light text-primary' ); ?> <?php echo esc_attr( $args['class'] ?? '' ); ?>">
    <?php if ( $is_dark ) : ?>
        <?php echo wp_get_attachment_image( $image, 'full', false, [ 'class' => 'page-hero__image', 'sizes' => '100vw' ] ); ?>
    <?php endif; ?>
    <div class="container">
        <?php if ( ! empty( $args['eyebrow'] ) ) : ?>
            <?php creators_eyebrow( $args['eyebrow'], 'page-hero__eyebrow' ); ?>
        <?php else : ?>
            <?php creators_breadcrumbs( 'page-hero__breadcrumbs' ); ?>
        <?php endif; ?>
        <?php
        // Korte tekst (max. 60 tekens) rechts, langere tekst onder de titel. Knoppen altijd onder de titel.
        // Gestapeld (contact): alles onder de titel.
        $stacked    = ! empty( $args['stacked'] );
        $text_right = $text && ! $stacked && mb_strlen( $text ) <= 60;
        $has_aside  = ! $stacked && ( $text_right || $contacts );
        ?>
        <div class="row gy-4">
            <div class="<?php echo $has_aside ? 'col-lg-7 col-xl-8' : 'col-lg-10 col-xl-9'; ?>">
                <h1 class="page-hero__title display-1 mb-0"><?php echo esc_html( $title ); ?></h1>
                <?php if ( $text && ! $text_right ) : ?>
                    <p class="page-hero__text page-hero__text--below mb-0"><?php echo esc_html( $text ); ?></p>
                <?php endif; ?>
                <?php if ( $buttons ) : ?>
                    <div class="page-hero__actions d-flex flex-wrap">
                        <?php foreach ( array_values( $buttons ) as $index => $button ) : ?>
                            <a href="<?php echo esc_url( $button['url'] ); ?>" class="btn <?php echo 0 === $index ? 'btn-danger' : ( $is_dark ? 'btn-light' : 'btn-primary' ); ?>" target="<?php echo esc_attr( $button['target'] ?: '_self' ); ?>"><?php echo esc_html( $button['title'] ); ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if ( $has_aside ) : ?>
                <div class="page-hero__aside col-lg-5 col-xl-4 d-flex flex-column align-items-lg-end text-lg-end">
                    <?php if ( $text_right ) : ?>
                        <p class="page-hero__text"><?php echo esc_html( $text ); ?></p>
                    <?php endif; ?>
                    <?php if ( $contacts ) : ?>
                        <div class="page-hero__contacts text-start">
                            <?php get_template_part( 'template-parts/components/component', 'contacts' ); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ( 'below' === $position ) : ?>
            <figure class="page-hero__media overflow-hidden mb-0">
                <?php echo wp_get_attachment_image( $image, 'full', false, [ 'class' => 'page-hero__photo', 'sizes' => '(min-width: 1400px) 1200px, 100vw' ] ); ?>
            </figure>
        <?php endif; ?>
    </div>
</section>
