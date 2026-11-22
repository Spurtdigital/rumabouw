<?php /* Template Name: Page - Contact */ get_header(); ?>
<?php
$details = get_field( 'details' ) ?: [];
$company = get_field( 'company', 'option' ) ?: [];
$route   = $details['map'] ?? '' ?: 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( creators_address( ', ' ) );
?>
<?php
get_template_part( 'template-parts/components/component', 'page-hero', [
    'image_position' => 'background',
    'buttons'        => [],
    'contacts'       => false,
    'stacked'        => true,
    'class'          => 'page-hero--overlap',
] );
?>

<?php get_template_part( 'template-parts/components/component', 'request' ); ?>

<section class="contact-details">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-5">
                <?php creators_eyebrow( $details['eyebrow'] ?? '' ?: __( 'Contactgegevens', 'creators' ), 'contact-details__eyebrow' ); ?>
                <h2 class="contact-details__title display-6 mb-0"><?php echo esc_html( $details['title'] ?? '' ?: __( 'Kom gerust langs', 'creators' ) ); ?></h2>

                <div class="contact-details__grid">
                    <div class="contact-details__item contact-details__item--wide">
                        <span class="contact-details__label d-block font-monospace small text-uppercase"><?php esc_html_e( 'Bezoekadres', 'creators' ); ?></span>
                        <address class="mb-0">
                            <?php if ( ! empty( $company['name'] ) ) : ?><?php echo esc_html( $company['name'] ); ?><br><?php endif; ?>
                            <?php echo creators_address(); ?>
                        </address>
                        <a href="<?php echo esc_url( $route ); ?>" class="contact-details__route link-arrow link-arrow--plain d-inline-flex align-items-center small fw-semibold" target="_blank" rel="noopener">
                            <?php esc_html_e( 'Routebeschrijving', 'creators' ); ?>
                            <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="contact-details__item">
                        <span class="contact-details__label d-block font-monospace small text-uppercase"><?php esc_html_e( 'Bellen', 'creators' ); ?></span>
                        <?php foreach ( get_field( 'contacts', 'option' ) ?: [] as $row ) : if ( empty( $row['phone'] ) ) continue; ?>
                            <span class="contact-details__name d-block"><?php echo esc_html( $row['name'] ?? '' ); ?></span>
                            <a href="<?php echo esc_attr( creators_tel( $row['phone'] ) ); ?>" class="contact-details__link"><?php echo esc_html( $row['phone'] ); ?></a>
                        <?php endforeach; ?>
                    </div>

                    <div class="contact-details__item">
                        <span class="contact-details__label d-block font-monospace small text-uppercase"><?php esc_html_e( 'E-mail', 'creators' ); ?></span>
                        <?php if ( $email = $company['email'] ?? '' ) : ?>
                            <a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>" class="contact-details__link"><?php echo esc_html( antispambot( $email ) ); ?></a>
                        <?php endif; ?>
                    </div>

                    <div class="contact-details__item">
                        <span class="contact-details__label d-block font-monospace small text-uppercase"><?php echo esc_html( get_field( 'footer', 'option' )['hours_title'] ?? '' ?: __( 'Openingstijden', 'creators' ) ); ?></span>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ( get_field( 'footer', 'option' )['hours'] ?? [] as $row ) : ?>
                                <li><?php echo esc_html( trim( ( $row['day'] ?? '' ) . ' ' . ( $row['time'] ?? '' ) ) ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="contact-details__item">
                        <span class="contact-details__label d-block font-monospace small text-uppercase"><?php esc_html_e( 'Bedrijfsgegevens', 'creators' ); ?></span>
                        <ul class="list-unstyled mb-0">
                            <?php if ( ! empty( $company['coc'] ) ) : ?><li>KvK <?php echo esc_html( $company['coc'] ); ?></li><?php endif; ?>
                            <?php if ( ! empty( $company['vat'] ) ) : ?><li>BTW <?php echo esc_html( $company['vat'] ); ?></li><?php endif; ?>
                            <?php if ( ! empty( $company['iban'] ) ) : ?><li>IBAN <?php echo esc_html( $company['iban'] ); ?></li><?php endif; ?>
                        </ul>
                    </div>

                    <div class="contact-details__item">
                        <span class="contact-details__label d-block font-monospace small text-uppercase"><?php esc_html_e( 'Volg ons', 'creators' ); ?></span>
                        <div class="contact-details__social">
                            <?php do_action( 'spurt_social' ); ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 offset-lg-1">
                <div class="contact-details__map position-relative overflow-hidden">
                    <iframe class="contact-details__frame" src="https://maps.google.com/maps?q=<?php echo rawurlencode( creators_address( ', ' ) ); ?>&z=15&output=embed" title="<?php esc_attr_e( 'Kaart met onze locatie', 'creators' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <a href="<?php echo esc_url( $route ); ?>" class="contact-details__pin d-flex align-items-center" target="_blank" rel="noopener">
                        <span class="contact-details__mark flex-shrink-0" aria-hidden="true"></span>
                        <span class="small">
                            <strong class="d-block"><?php echo esc_html( $company['name'] ?? '' ?: get_bloginfo( 'name' ) ); ?></strong>
                            <?php echo creators_address( ', ' ); ?>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_template_part( 'template-parts/components/component', 'projects', array_merge( get_field( 'projects' ) ?: [], [ 'dark' => true ] ) ); ?>

<?php get_footer(); ?>
