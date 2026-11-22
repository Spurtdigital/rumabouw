<?php
// Nieuwe onderdelen (intro, cards, usps, steps, projects, services) vallen terug op Thema opties → Builder.
if ( have_rows( 'builder' ) ) :
    $defaults = get_field( 'builder', 'option' ) ?: [];
    // Opeenvolgende losse foto's (media) worden samen één fotogrid
    $layouts  = array_column( get_field( 'builder', false, false ) ?: [], 'acf_fc_layout' );
?>
<div class="builder">
    <?php while ( have_rows( 'builder' ) ) : the_row(); ?>

        <?php if ( get_row_layout() === 'text' ) : ?>
            <section class="builder-row">
                <div class="container">
                    <div class="row">
                        <div class="builder-text col-xl-8 col-lg-10">
                            <?php the_sub_field( 'text' ); ?>
                        </div>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'media' ) : // foto of video ?>
            <?php
            $image       = get_sub_field( 'image' );
            $image_video = get_sub_field( 'video' );
            $row         = get_row_index() - 1;
            $in_run      = ( $layouts[ $row - 1 ] ?? '' ) === 'media' || ( $layouts[ $row + 1 ] ?? '' ) === 'media';
            $run_start   = $in_run && ( $layouts[ $row - 1 ] ?? '' ) !== 'media';
            $run_end     = $in_run && ( $layouts[ $row + 1 ] ?? '' ) !== 'media';
            ?>
            <?php if ( ! $in_run || $run_start ) : ?>
                <section class="builder-row">
                    <div class="container">
                        <div class="<?php echo $in_run ? 'builder-photos' : 'builder-photo'; ?>">
            <?php endif; ?>
                            <figure class="builder-media<?php echo get_sub_field( 'video_url' ) ? ' builder-media--video' : ''; ?><?php echo $in_run ? '' : ' builder-media--corner'; ?> position-relative mb-0">
                                <div class="builder-media__image overflow-hidden">
                                    <?php if ( $image_video ) : ?>
                                        <video autoplay muted loop playsinline<?php if ( $image ) : ?> poster="<?php echo esc_url( $image['url'] ?? '' ); ?>"<?php endif; ?>>
                                            <source src="<?php echo esc_url( $image_video ); ?>" type="video/mp4">
                                        </video>
                                    <?php elseif ( $image ) : ?>
                                        <?php echo wp_get_attachment_image( $image['ID'] ?? 0, 'full', false, [ 'sizes' => $in_run ? '(min-width: 992px) 50vw, 100vw' : '(min-width: 1400px) 1000px, 100vw' ] ); ?>
                                    <?php endif; ?>
                                </div>
                                <?php if ( get_sub_field( 'text' ) ) : ?>
                                    <figcaption class="builder-media__content small"><?php the_sub_field( 'text' ); ?></figcaption>
                                <?php endif; ?>
                                <?php if ( get_sub_field( 'video_url' ) ) : ?>
                                    <a href="<?php echo esc_url( get_sub_field( 'video_url' ) ); ?>" class="builder-media__play d-flex align-items-center justify-content-center rounded-circle stretched-link" data-fancybox aria-label="<?php esc_attr_e( 'Video afspelen', 'creators' ); ?>"><i class="fa-solid fa-play fa-lg" aria-hidden="true"></i></a>
                                <?php elseif ( $in_run && $image ) : ?>
                                    <a href="<?php echo esc_url( $image['url'] ?? '' ); ?>" class="stretched-link" data-fancybox="photos" aria-label="<?php esc_attr_e( 'Foto vergroten', 'creators' ); ?>"></a>
                                <?php endif; ?>
                            </figure>
            <?php if ( ! $in_run || $run_end ) : ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

        <?php elseif ( get_row_layout() === 'form' ) : ?>
            <section class="builder-row">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-8 col-lg-10">
                            <div class="builder-form bg-light">
                                <?php foreach ( get_sub_field( 'form' ) ?: [] as $form ) : ?>
                                    <?php echo do_shortcode( '[contact-form-7 id="' . absint( $form->ID ) . '"]' ); ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'quote' ) : ?>
            <section class="builder-row">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-8 col-lg-10">
                            <blockquote class="builder-quote position-relative mb-0">
                                <i class="builder-quote__icon fa-solid fa-quote-left fa-xl" aria-hidden="true"></i>
                                <p class="builder-quote__quote fs-3"><?php the_sub_field( 'quote' ); ?></p>
                                <?php if ( get_sub_field( 'quoter' ) ) : ?>
                                    <footer class="builder-quote__quoter d-flex align-items-center font-monospace small text-uppercase"><?php the_sub_field( 'quoter' ); ?></footer>
                                <?php endif; ?>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'buttons' ) : ?>
            <section class="builder-row">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-8 col-lg-10">
                            <div class="d-flex flex-wrap gap-2">
                                <?php $button_count = 0; while ( have_rows( 'buttons' ) ) : the_row(); $button_count++; ?>
                                    <a href="<?php echo esc_url( get_sub_field( 'link' ) ); ?>" class="btn <?php echo $button_count < 2 ? 'btn-danger' : 'btn-primary'; ?>"><?php the_sub_field( 'label' ); ?></a>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'gallery' ) : ?>
            <section class="builder-row builder-gallery overflow-hidden">
                <div class="container">
                    <div class="builder-gallery__slider swiper js-builder-slider">
                        <div class="swiper-wrapper">
                            <?php while ( have_rows( 'images' ) ) : the_row(); $slider_image = get_sub_field( 'image' ); if ( ! $slider_image ) continue; ?>
                                <div class="builder-gallery__slide swiper-slide">
                                    <a href="<?php echo esc_url( $slider_image['url'] ?? '' ); ?>" class="builder-gallery__media d-block overflow-hidden" data-fancybox="gallery-<?php echo esc_attr( get_row_index() ); ?>">
                                        <?php echo wp_get_attachment_image( $slider_image['ID'] ?? 0, 'large', false, [ 'class' => 'builder-gallery__image', 'sizes' => '(min-width: 768px) 480px, 85vw' ] ); ?>
                                    </a>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                    <div class="builder-gallery__footer d-flex align-items-center">
                        <div class="builder-gallery__progress flex-grow-1"><span class="js-slider-progress"></span></div>
                        <span class="builder-gallery__count font-monospace small js-slider-count"></span>
                        <button type="button" class="round-button rounded-circle js-slider-prev" aria-label="<?php esc_attr_e( 'Vorige foto', 'creators' ); ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
                        <button type="button" class="round-button round-button--red rounded-circle js-slider-next" aria-label="<?php esc_attr_e( 'Volgende foto', 'creators' ); ?>"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'faq' ) : ?>
            <section class="builder-row">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-8 col-lg-10">
                            <?php if ( get_sub_field( 'title' ) ) : ?>
                                <h2 class="builder-title display-6"><?php the_sub_field( 'title' ); ?></h2>
                            <?php endif; ?>
                            <div class="builder-faq">
                                <?php while ( have_rows( 'items' ) ) : the_row(); ?>
                                    <div class="builder-faq__item js-faq">
                                        <button type="button" aria-expanded="false" class="builder-faq__header d-flex align-items-center justify-content-between w-100 fs-5 text-start js-faq-toggle">
                                            <?php the_sub_field( 'title' ); ?>
                                            <span class="builder-faq__toggler d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" aria-hidden="true"><i class="fa-solid fa-plus fa-xs"></i></span>
                                        </button>
                                        <div class="builder-faq__content js-faq-content">
                                            <?php the_sub_field( 'text' ); ?>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'posts' ) : ?>
            <section class="builder-row">
                <div class="container">
                    <?php if ( get_sub_field( 'title' ) ) : ?>
                        <h2 class="builder-title display-6"><?php the_sub_field( 'title' ); ?></h2>
                    <?php endif; ?>
                    <div class="row gy-5">
                        <?php foreach ( get_sub_field( 'posts' ) ?: [] as $post ) : setup_postdata( $post ); ?>
                            <div class="col-md-6 col-lg-4">
                                <?php get_template_part( 'template-parts/blocks/block', 'post' === get_post_type() ? 'post' : 'project' ); ?>
                            </div>
                        <?php endforeach; wp_reset_postdata(); ?>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'split' ) : // tekst + afbeelding (+ lijst) ?>
            <?php
            $split_image = get_sub_field( 'image' );
            $split_video = get_sub_field( 'video' );
            $image_left  = get_sub_field( 'position' ) === 'left';
            ?>
            <section class="builder-row builder-row--section">
                <div class="container">
                    <div class="row align-items-center gy-5">
                        <div class="col-lg-6 <?php echo $image_left ? 'order-lg-first' : 'order-lg-last offset-lg-1'; ?>">
                            <div class="builder-split__media builder-split__media--<?php echo $image_left ? 'left' : 'right'; ?> position-relative">
                                <?php if ( $split_video ) : ?>
                                    <video autoplay muted loop playsinline<?php if ( $split_image ) : ?> poster="<?php echo esc_url( $split_image['url'] ?? '' ); ?>"<?php endif; ?>>
                                        <source src="<?php echo esc_url( $split_video ); ?>" type="video/mp4">
                                    </video>
                                <?php elseif ( $split_image ) : ?>
                                    <?php echo wp_get_attachment_image( $split_image['ID'] ?? 0, 'full', false, [ 'sizes' => '(min-width: 992px) 600px, 100vw' ] ); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-lg-5 <?php echo $image_left ? 'offset-lg-1' : ''; ?>">
                                <?php creators_eyebrow( get_sub_field( 'eyebrow' ), 'builder-eyebrow' ); ?>
                            <?php if ( get_sub_field( 'title' ) ) : ?>
                                <h2 class="builder-title display-6"><?php the_sub_field( 'title' ); ?></h2>
                            <?php endif; ?>
                            <div class="builder-split__text"><?php the_sub_field( 'text' ); ?></div>
                            <?php if ( have_rows( 'items' ) ) : ?>
                                <ul class="builder-split__list list-unstyled mb-0">
                                    <?php while ( have_rows( 'items' ) ) : the_row(); ?>
                                        <li class="builder-split__item">
                                            <span class="d-block fw-semibold"><?php the_sub_field( 'title' ); ?></span>
                                            <span class="builder-split__note d-block small"><?php the_sub_field( 'text' ); ?></span>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'grid' ) : // fotogrid ?>
            <?php $grid_view = get_sub_field( 'style' ); ?>
            <section class="builder-row">
                <div class="container">
                    <div class="builder-grid builder-grid--<?php echo 'masonry' === $grid_view ? 'masonry' : 'columns'; ?><?php echo 'masonry' === $grid_view ? '' : ' row g-3'; ?>">
                        <?php while ( have_rows( 'images' ) ) : the_row(); $grid_image = get_sub_field( 'image' ); if ( ! $grid_image ) continue; ?>
                            <?php if ( 'masonry' !== $grid_view ) : ?><div class="<?php echo '2' === $grid_view ? 'col-md-6' : 'col-md-4'; ?>"><?php endif; ?>
                                <a href="<?php echo esc_url( $grid_image['url'] ?? '' ); ?>" class="builder-grid__item d-block overflow-hidden" data-fancybox="grid-<?php echo esc_attr( get_row_index() ); ?>">
                                    <?php echo wp_get_attachment_image( $grid_image['ID'] ?? 0, 'large', false, [ 'class' => 'builder-grid__image', 'sizes' => '(min-width: 768px) 33vw, 100vw' ] ); ?>
                                </a>
                            <?php if ( 'masonry' !== $grid_view ) : ?></div><?php endif; ?>
                        <?php endwhile; ?>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'intro' ) : // intro met foto's ?>
            <?php $images = get_sub_field( 'images' ) ?: []; ?>
            <section class="builder-row builder-row--section<?php echo get_sub_field( 'light' ) ? ' bg-light' : ''; ?>">
                <div class="container">
                    <div class="row gy-3">
                        <div class="col-lg-3">
                                <?php creators_eyebrow( get_sub_field( 'eyebrow' ), 'builder-intro__eyebrow' ); ?>
                        </div>
                        <div class="col-lg-9">
                            <?php if ( get_sub_field( 'title' ) ) : ?>
                                <h2 class="builder-title display-6"><?php echo wp_kses( get_sub_field( 'title' ), [ 'br' => [] ] ); ?></h2>
                            <?php endif; ?>
                            <div class="builder-intro__text"><?php the_sub_field( 'text' ); ?></div>
                        </div>
                    </div>
                    <?php if ( $images ) : ?>
                        <div class="builder-intro__images builder-intro__images--<?php echo count( $images ); ?>">
                            <?php foreach ( $images as $index => $image_id ) : ?>
                                <figure class="builder-intro__figure overflow-hidden mb-0">
                                    <?php echo wp_get_attachment_image( $image_id, 'large', false, [ 'class' => 'builder-intro__image', 'sizes' => 0 === $index ? '(min-width: 992px) 700px, 100vw' : '(min-width: 992px) 500px, 100vw' ] ); ?>
                                </figure>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'cards' ) : // kaarten ?>
            <section class="builder-row builder-row--section<?php echo get_sub_field( 'light' ) ? ' bg-light' : ''; ?>">
                <div class="container">
                    <div class="row gy-3">
                        <div class="col-lg-3">
                                <?php creators_eyebrow( get_sub_field( 'eyebrow' ), 'builder-intro__eyebrow' ); ?>
                        </div>
                        <div class="col-lg-9 col-xl-6">
                            <?php if ( get_sub_field( 'title' ) ) : ?>
                                <h2 class="builder-title display-6"><?php echo wp_kses( get_sub_field( 'title' ), [ 'br' => [] ] ); ?></h2>
                            <?php endif; ?>
                            <?php if ( get_sub_field( 'text' ) ) : ?>
                                <p class="builder-cards__intro mb-0"><?php the_sub_field( 'text' ); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="builder-cards__items row g-3">
                        <?php while ( have_rows( 'items' ) ) : the_row(); $card_link = get_sub_field( 'link' ); ?>
                            <div class="col-md-6 col-lg-4">
                                <article class="builder-card position-relative h-100 bg-white">
                                    <div class="builder-card__media overflow-hidden">
                                        <?php echo wp_get_attachment_image( get_sub_field( 'image' ), 'large', false, [ 'class' => 'builder-card__image', 'sizes' => '(min-width: 992px) 380px, 100vw' ] ); ?>
                                    </div>
                                    <div class="builder-card__body">
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <h3 class="builder-card__title fs-4 mb-0"><?php the_sub_field( 'title' ); ?></h3>
                                            <?php if ( get_sub_field( 'label' ) ) : ?>
                                                <span class="builder-card__label<?php echo get_sub_field( 'highlight' ) ? ' builder-card__label--highlight' : ''; ?> flex-shrink-0 font-monospace text-uppercase"><?php the_sub_field( 'label' ); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ( get_sub_field( 'text' ) ) : ?>
                                            <p class="builder-card__text small mb-0"><?php the_sub_field( 'text' ); ?></p>
                                        <?php endif; ?>
                                        <?php if ( ! empty( $card_link['url'] ) ) : ?>
                                            <a href="<?php echo esc_url( $card_link['url'] ); ?>" class="stretched-link" target="<?php echo esc_attr( $card_link['target'] ?: '_self' ); ?>" aria-label="<?php echo esc_attr( $card_link['title'] ?: get_sub_field( 'title' ) ); ?>"></a>
                                        <?php endif; ?>
                                    </div>
                                </article>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'usps' ) : // waarom ruma ?>
            <?php $usp_items = get_sub_field( 'items' ) ?: ( $defaults['usps']['items'] ?? [] ); ?>
            <section class="builder-row builder-row--section builder-row--usps<?php echo get_sub_field( 'light' ) ? ' bg-light' : ''; ?>">
                <div class="container">
                    <div class="row gy-4">
                        <div class="col-lg-3">
                            <?php creators_eyebrow( get_sub_field( 'eyebrow' ) ?: ( $defaults['usps']['eyebrow'] ?? '' ) ?: __( 'Waarom Ruma', 'creators' ), 'builder-usps__eyebrow' ); ?>
                        </div>
                        <div class="col-lg-9">
                            <ol class="builder-usps__items builder-usps__items--<?php echo count( $usp_items ); ?> list-unstyled mb-0">
                                <?php foreach ( $usp_items as $index => $item ) : ?>
                                    <li class="builder-usps__item">
                                        <span class="builder-usps__number d-block font-monospace small"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
                                        <h3 class="builder-usps__title fs-5"><?php echo esc_html( $item['title'] ?? '' ); ?></h3>
                                        <p class="builder-usps__text mb-0"><?php echo esc_html( $item['text'] ?? '' ); ?></p>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'steps' ) : // werkwijze ?>
            <?php
            $step_items  = get_sub_field( 'items' ) ?: ( $defaults['steps']['items'] ?? [] );
            $step_button = get_sub_field( 'button' ) ?: ( $defaults['steps']['button'] ?? [] );
            ?>
            <section class="builder-row builder-row--section<?php echo get_sub_field( 'light' ) ? ' bg-light' : ''; ?>">
                <div class="container">
                    <?php creators_eyebrow( get_sub_field( 'eyebrow' ) ?: ( $defaults['steps']['eyebrow'] ?? '' ) ?: __( 'Werkwijze', 'creators' ), 'builder-eyebrow' ); ?>
                    <h2 class="builder-title display-6"><?php echo esc_html( get_sub_field( 'title' ) ?: ( $defaults['steps']['title'] ?? '' ) ?: __( 'Zo werkt het', 'creators' ) ); ?></h2>
                    <ol class="builder-steps__items row g-3 list-unstyled mb-0">
                        <?php foreach ( $step_items as $index => $item ) : ?>
                            <li class="col-md-6 col-lg-3">
                                <div class="builder-steps__item h-100 bg-white">
                                    <span class="builder-steps__number<?php echo 0 === $index ? ' builder-steps__number--active' : ''; ?> d-inline-flex align-items-center justify-content-center rounded-circle font-monospace small"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
                                    <h3 class="builder-steps__title fs-5"><?php echo esc_html( $item['title'] ?? '' ); ?></h3>
                                    <p class="builder-steps__text small mb-0"><?php echo esc_html( $item['text'] ?? '' ); ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <?php if ( ! empty( $step_button['url'] ) ) : ?>
                        <a href="<?php echo esc_url( $step_button['url'] ); ?>" class="builder-steps__button btn btn-primary" target="<?php echo esc_attr( $step_button['target'] ?: '_self' ); ?>"><?php echo esc_html( $step_button['title'] ); ?></a>
                    <?php endif; ?>
                </div>
            </section>

        <?php elseif ( get_row_layout() === 'projects' ) : // projecten slider ?>
            <?php
            get_template_part( 'template-parts/components/component', 'projects', [
                'eyebrow' => get_sub_field( 'eyebrow' ) ?: ( $defaults['projects']['eyebrow'] ?? '' ),
                'title'   => get_sub_field( 'title' ) ?: ( $defaults['projects']['title'] ?? '' ),
                'link'    => get_sub_field( 'link' ) ?: ( $defaults['projects']['link'] ?? [] ),
                'posts'   => get_sub_field( 'posts' ) ?: [],
                'random'  => true,
                'dark'    => true,
                'class'   => 'builder-row builder-row--section builder-row--dark',
            ] );
            ?>

        <?php elseif ( get_row_layout() === 'services' ) : // wat we ook doen ?>
            <?php
            get_template_part( 'template-parts/components/component', 'services', [
                'eyebrow' => get_sub_field( 'eyebrow' ) ?: ( $defaults['services']['eyebrow'] ?? '' ),
                'title'   => get_sub_field( 'title' ) ?: ( $defaults['services']['title'] ?? '' ),
                'link'    => get_sub_field( 'link' ) ?: ( $defaults['services']['link'] ?? [] ),
                'posts'   => get_sub_field( 'posts' ) ?: [],
                'class'   => 'builder-row builder-row--section',
            ] );
            ?>
        <?php endif; ?>

    <?php endwhile; ?>
</div>
<?php endif; ?>
