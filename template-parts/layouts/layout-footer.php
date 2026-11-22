<?php
$cta      = get_field( 'footer_cta', 'option' ) ?: [];
$footer   = get_field( 'footer', 'option' ) ?: [];
$contacts = get_field( 'contacts', 'option' ) ?: [];
?>
<section class="footer-cta bg-light text-primary">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-9">
                <h2 class="footer-cta__title display-5 mb-0"><?php echo wp_kses( $cta['title'] ?? '' ?: __( 'Benieuwd geworden?<br>Neem contact !', 'creators' ), [ 'br' => [] ] ); ?></h2>
            </div>
            <div class="col-lg-3">
                <div>
                    <div class="mb-3">
                        <?php get_template_part( 'template-parts/components/component', 'contacts', [ 'text' => $cta['text'] ?? '' ] ); ?>
                    </div>
                    <?php if ( ! empty( $cta['button']['url'] ) ) : ?>
                        <a href="<?php echo esc_url( $cta['button']['url'] ); ?>" class="btn btn-danger" target="<?php echo esc_attr( $cta['button']['target'] ?: '_self' ); ?>">
                            <?php echo esc_html( $cta['button']['title'] ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer text-white">
    <div class="container">
        <div class="footer__columns row gy-lg-5">
            <div class="footer__column footer__column--about col-lg-12">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer__logo" aria-label="Ruma Bouw"></a>
                <p class="footer__text"><?php echo esc_html( $footer['text'] ?? '' ); ?></p>
                <?php if ( ! empty( $footer['hours'] ) ) : ?>
                    <span class="footer__label d-block font-monospace small text-uppercase"><?php echo esc_html( $footer['hours_title'] ?? '' ?: __( 'Openingstijden', 'creators' ) ); ?></span>
                    <ul class="footer__hours list-unstyled mb-0">
                        <?php foreach ( $footer['hours'] as $row ) : ?>
                            <li><?php echo esc_html( trim( ( $row['day'] ?? '' ) . ' ' . ( $row['time'] ?? '' ) ) ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="footer__column footer__column--services col-lg-3">
                <button type="button" class="footer__label footer__toggle d-flex align-items-center justify-content-between w-100 font-monospace small text-uppercase js-footer-toggle" aria-expanded="false">
                    <?php echo esc_html( $footer['services_title'] ?? '' ?: __( 'Diensten', 'creators' ) ); ?>
                    <span class="footer__icon" aria-hidden="true"></span>
                </button>
                <div class="footer__collapse">
                    <div class="footer__inner">
                        <ul class="footer__menu">
                            <?php $solutions_query = new WP_Query( [
                                'post_type'      => 'oplossingen',
                                'posts_per_page' => -1,
                                'no_found_rows'  => true,
                            ] ); ?>
                            <?php while ( $solutions_query->have_posts() ) : $solutions_query->the_post(); ?>
                                <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer__column footer__column--menu col-lg-3">
                <button type="button" class="footer__label footer__toggle d-flex align-items-center justify-content-between w-100 font-monospace small text-uppercase js-footer-toggle" aria-expanded="false">
                    <?php echo esc_html( $footer['menu_title'] ?? '' ?: 'Ruma' ); ?>
                    <span class="footer__icon" aria-hidden="true"></span>
                </button>
                <div class="footer__collapse">
                    <div class="footer__inner">
                        <?php creators_footer_menu(); ?>
                    </div>
                </div>
            </div>
            <div class="footer__column footer__column--info col-lg-3">
                <button type="button" class="footer__label footer__toggle d-flex align-items-center justify-content-between w-100 font-monospace small text-uppercase js-footer-toggle" aria-expanded="false">
                    <?php echo esc_html( $footer['info_title'] ?? '' ?: __( 'Informatie', 'creators' ) ); ?>
                    <span class="footer__icon" aria-hidden="true"></span>
                </button>
                <div class="footer__collapse">
                    <div class="footer__inner">
                        <?php creators_footer_menu_2(); ?>
                    </div>
                </div>
            </div>
            <div class="footer__column footer__column--contact col-lg-3">
                <button type="button" class="footer__label footer__toggle d-flex align-items-center justify-content-between w-100 font-monospace small text-uppercase js-footer-toggle" aria-expanded="false">
                    <?php echo esc_html( $footer['contact_title'] ?? '' ?: __( 'Contact', 'creators' ) ); ?>
                    <span class="footer__icon" aria-hidden="true"></span>
                </button>
                <div class="footer__collapse">
                    <div class="footer__inner">
                        <ul class="footer__menu">
                            <?php foreach ( $contacts as $row ) : if ( empty( $row['phone'] ) ) continue; ?>
                                <li><a href="<?php echo esc_attr( creators_tel( $row['phone'] ) ); ?>"><?php echo esc_html( trim( ( $row['name'] ?? '' ) . ' ' . $row['phone'] ) ); ?></a></li>
                            <?php endforeach; ?>
                            <?php if ( $email = get_field( 'company', 'option' )['email'] ?? '' ) : ?>
                                <li><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></li>
                            <?php endif; ?>
                        </ul>
                        <address class="footer__address">
                            <?php echo creators_address(); ?>
                        </address>
                        <div class="footer__social">
                            <?php do_action( 'spurt_social' ); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer__bottom row align-items-center gy-3 gy-md-0">
            <div class="col-md-4">
                <span class="small"><?php echo esc_html( $footer['logos_text'] ?? '' ?: __( 'Wij zijn aangesloten bij', 'creators' ) ); ?></span>
            </div>
            <div class="col-md-4">
                <?php if ( ! empty( $footer['logos'] ) ) : ?>
                    <ul class="footer__logos list-unstyled d-flex justify-content-md-center align-items-center mb-0">
                        <?php foreach ( $footer['logos'] as $row ) : ?>
                            <li><?php echo wp_get_attachment_image( $row['image'] ?? 0, 'full', false, [ 'class' => 'footer__image' ] ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="col-md-4 d-flex justify-content-md-end">
                <?php do_action( 'spurt_branding' ); ?>
            </div>
        </div>
    </div>
</footer>
