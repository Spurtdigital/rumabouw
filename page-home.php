<?php /* Template Name: Page - Home */ get_header(); ?>

<?php $hero = get_field( 'hero' ) ?: []; ?>
<section class="home-hero bg-light text-primary">
    <div class="container">
        <?php creators_eyebrow( $hero['eyebrow'] ?? '', '', 'text-secondary' ); ?>
        <div class="row gy-4">
            <div class="col-lg-8 col-xl-9">
                <h1 class="home-hero__title display-1 mb-0"><?php echo esc_html( $hero['title'] ?? '' ?: get_the_title() ); ?></h1>
            </div>
            <div class="col-lg-4 col-xl-3">
                <?php if ( ! empty( $hero['text'] ) ) : ?>
                    <p class="home-hero__text"><?php echo esc_html( $hero['text'] ); ?></p>
                <?php endif; ?>
                <?php get_template_part( 'template-parts/components/component', 'contacts' ); ?>
                <?php if ( ! empty( $hero['link']['url'] ) ) : ?>
                    <a href="<?php echo esc_url( $hero['link']['url'] ); ?>" class="home-hero__link link-arrow d-inline-flex align-items-center small" target="<?php echo esc_attr( $hero['link']['target'] ?: '_self' ); ?>">
                        <?php echo esc_html( $hero['link']['title'] ); ?>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if ( ! empty( $hero['cards'] ) ) : ?>
        <div class="home-hero__cards">
            <?php foreach ( $hero['cards'] as $i => $card ) : ?>
                <article class="home-card position-relative overflow-hidden text-white">
                    <?php echo wp_get_attachment_image( $card['image'] ?? 0, 'full', false, [ 'class' => 'home-card__image', 'sizes' => '(min-width: 992px) 25vw, 80vw' ] ); ?>
                    <div class="home-card__content">
                        <span class="home-card__number d-block font-monospace"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
                        <h2 class="home-card__title fs-4 fw-semibold mb-2"><?php echo esc_html( $card['title'] ?? '' ); ?></h2>
                        <div class="home-card__reveal">
                            <div class="home-card__more">
                                <?php if ( ! empty( $card['text'] ) ) : ?>
                                    <p class="home-card__text small d-none d-md-block"><?php echo esc_html( $card['text'] ); ?></p>
                                <?php endif; ?>
                                <?php if ( ! empty( $card['link']['url'] ) ) : ?>
                                    <a href="<?php echo esc_url( $card['link']['url'] ); ?>" class="home-card__link stretched-link d-inline-flex align-items-center small fw-semibold" target="<?php echo esc_attr( $card['link']['target'] ?: '_self' ); ?>">
                                        <span class="d-none d-md-inline"><?php echo esc_html( $card['link']['title'] ); ?></span>
                                        <span class="home-card__icon rounded-circle"><i class="fa-solid fa-arrow-right fa-2xs" aria-hidden="true"></i></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php $about = get_field( 'about' ) ?: []; ?>
<section class="home-about text-primary">
    <div class="container">
        <div class="row gy-3">
            <div class="col-lg-3">
                <?php creators_eyebrow( $about['eyebrow'] ?? '' ?: __( 'Over ons', 'creators' ), 'home-about__eyebrow', 'text-secondary' ); ?>
            </div>
            <div class="col-lg-9">
                <h2 class="home-about__title display-6"><?php echo wp_kses( $about['title'] ?? '', [ 'br' => [] ] ); ?></h2>
                <?php if ( ! empty( $about['text'] ) ) : ?>
                    <p class="home-about__text lead"><?php echo esc_html( $about['text'] ); ?></p>
                <?php endif; ?>
                <?php if ( ! empty( $about['items'] ) ) : ?>
                    <ol class="home-about__items list-unstyled mb-0">
                        <?php foreach ( $about['items'] as $i => $item ) : ?>
                            <li class="home-about__item">
                                <span class="home-about__number d-block font-monospace small"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
                                <span class="fs-5 fw-semibold"><?php echo esc_html( $item['title'] ?? '' ); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
$services       = get_field( 'services' ) ?: [];
$services_query = new WP_Query( [
    'post_type'      => 'oplossingen',
    'posts_per_page' => -1,
    'no_found_rows'  => true,
] );
?>
<section class="home-services bg-light text-primary">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-6">
                <?php creators_eyebrow( $services['eyebrow'] ?? '' ?: __( 'Diensten', 'creators' ), 'home-services__eyebrow', 'text-secondary' ); ?>
                <h2 class="home-services__title display-6"><?php echo esc_html( $services['title'] ?? '' ); ?></h2>
                <ol class="home-services__list list-unstyled mb-0 js-services-list">
                    <?php while ( $services_query->have_posts() ) : $services_query->the_post(); ?>
                        <li class="home-services__item<?php echo 0 === $services_query->current_post ? ' is-active' : ''; ?>" data-index="<?php echo esc_attr( $services_query->current_post ); ?>">
                            <a href="<?php the_permalink(); ?>" class="home-services__link d-flex align-items-center">
                                <span class="home-services__number font-monospace small"><?php echo esc_html( sprintf( '%02d', $services_query->current_post + 1 ) ); ?></span>
                                <span class="home-services__name fs-3 flex-grow-1"><?php the_title(); ?></span>
                                <i class="home-services__arrow fa-solid fa-arrow-right fa-sm" aria-hidden="true"></i>
                            </a>
                        </li>
                    <?php endwhile; ?>
                </ol>
                <?php if ( ! empty( $services['link']['url'] ) ) : ?>
                    <a href="<?php echo esc_url( $services['link']['url'] ); ?>" class="home-services__more link-arrow d-inline-flex align-items-center small fw-semibold" target="<?php echo esc_attr( $services['link']['target'] ?: '_self' ); ?>">
                        <?php echo esc_html( $services['link']['title'] ); ?>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </div>
            <div class="col-lg-6 d-none d-lg-flex justify-content-end">
                <div class="home-services__media position-relative">
                    <?php $services_query->rewind_posts(); ?>
                    <?php while ( $services_query->have_posts() ) : $services_query->the_post(); ?>
                        <figure class="home-services__figure position-absolute overflow-hidden mb-0<?php echo 0 === $services_query->current_post ? ' is-active' : ''; ?>" data-index="<?php echo esc_attr( $services_query->current_post ); ?>">
                            <?php echo wp_get_attachment_image( get_post_thumbnail_id() ?: ( $services['image'] ?? 0 ), 'full', false, [ 'class' => 'home-services__image', 'sizes' => '(min-width: 992px) 483px, 100vw' ] ); ?>
                            <figcaption class="home-services__label position-absolute rounded-pill small fw-semibold"><?php the_title(); ?></figcaption>
                        </figure>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$team     = get_field( 'team' ) ?: [];
$contacts = get_field( 'contacts', 'option' ) ?: [];
?>
<section class="home-team text-white">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="home-team__media position-relative">
                    <?php echo wp_get_attachment_image( $team['image'] ?? 0, 'full', false, [ 'class' => 'home-team__image position-relative', 'sizes' => '(min-width: 992px) 480px, 100vw' ] ); ?>
                </div>
            </div>
            <div class="col-lg-6">
                <?php creators_eyebrow( $team['eyebrow'] ?? '' ?: __( 'Wie we zijn', 'creators' ), 'home-team__eyebrow' ); ?>
                <h2 class="home-team__title display-6"><?php echo esc_html( $team['title'] ?? '' ); ?></h2>
                <?php if ( ! empty( $team['text'] ) ) : ?>
                    <p class="home-team__text"><?php echo esc_html( $team['text'] ); ?></p>
                <?php endif; ?>
                <?php if ( $contacts ) : ?>
                    <ul class="home-team__contacts list-unstyled mb-0">
                        <?php foreach ( $contacts as $row ) : ?>
                            <li class="home-team__contact">
                                <a href="<?php echo esc_attr( creators_tel( $row['phone'] ?? '' ) ); ?>" class="home-team__link d-flex align-items-center">
                                    <?php echo wp_get_attachment_image( $row['image'] ?? 0, 'thumbnail', false, [ 'class' => 'home-team__avatar rounded-circle', 'alt' => $row['name'] ?? '' ] ); ?>
                                    <span class="flex-grow-1 small lh-sm">
                                        <span class="d-block"><?php echo esc_html( $row['name'] ?? '' ); ?></span>
                                        <span class="home-team__phone d-block"><?php echo esc_html( $row['phone'] ?? '' ); ?></span>
                                    </span>
                                    <span class="home-team__icon rounded-circle"><i class="fa-solid fa-arrow-right fa-2xs" aria-hidden="true"></i></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if ( ! empty( $team['note'] ) ) : ?>
                    <p class="home-team__note font-monospace small mb-0"><?php echo esc_html( $team['note'] ); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php get_template_part( 'template-parts/components/component', 'projects', get_field( 'projects' ) ?: [] ); ?>

<?php
$news  = get_field( 'news' ) ?: [];
$items = $news['items'] ?? [];
if ( ! $items ) {
    $items = array_map( fn( $id ) => [ 'post' => $id ], get_posts( [ 'numberposts' => 3, 'fields' => 'ids' ] ) );
}
?>
<section class="home-news text-primary">
    <div class="container">
        <div class="home-news__head d-flex align-items-end justify-content-between gap-4">
            <div>
                <?php creators_eyebrow( $news['eyebrow'] ?? '' ?: __( 'Actueel', 'creators' ), 'home-news__eyebrow', 'text-secondary' ); ?>
                <h2 class="home-news__title display-6 mb-0"><?php echo esc_html( $news['title'] ?? '' ); ?></h2>
            </div>
            <?php if ( ! empty( $news['link']['url'] ) ) : ?>
                <a href="<?php echo esc_url( $news['link']['url'] ); ?>" class="home-news__more link-arrow d-inline-flex align-items-center small flex-shrink-0" target="<?php echo esc_attr( $news['link']['target'] ?: '_self' ); ?>">
                    <?php echo esc_html( $news['link']['title'] ); ?>
                    <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
        </div>
        <div class="row gy-5">
            <?php foreach ( $items as $item ) : if ( empty( $item['post'] ) ) continue; ?>
                <div class="col-md-6 col-lg-4">
                    <?php get_template_part( 'template-parts/blocks/block', 'post', $item ); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
