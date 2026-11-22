<?php
/**
 * Aanvraagformulier in stappen (contactpagina).
 * Tab 1: kennismaking plannen in 4 stappen, tab 2: kort contactformulier.
 * Verwerking: inc/request.php (admin-post).
 */
$form     = get_field( 'form' ) ?: [];
$status   = sanitize_key( $_GET['aanvraag'] ?? '' );
$services = array_filter( array_column( $form['services'] ?? [], 'title' ) ) ?: [
    'Zorgwoning', 'Nieuwbouw woning', 'Verbouw & aanbouw', 'Afbouw', 'Renovatie', "Veranda's & overkappingen", 'Glazen wanden', 'Iets anders',
];
$steps = [
    1 => __( 'Wat wil je laten doen?', 'creators' ),
    2 => __( 'Over je project', 'creators' ),
    3 => __( 'Kennismaken', 'creators' ),
    4 => __( 'Je gegevens', 'creators' ),
];
?>
<section class="request js-request">
    <div class="container">
        <div class="row gy-5">
            <div class="request__aside col-lg-5 order-2 order-lg-1">
                <ol class="request__steps d-none d-lg-block list-unstyled mb-0">
                    <?php foreach ( $steps as $number => $label ) : ?>
                        <li class="request__step d-flex align-items-center<?php echo 1 === $number ? ' is-active' : ''; ?>" data-step="<?php echo esc_attr( $number ); ?>">
                            <span class="request__number d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-circle font-monospace"><?php echo esc_html( sprintf( '%02d', $number ) ); ?></span>
                            <?php echo esc_html( $label ); ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <div class="request__call">
                    <?php get_template_part( 'template-parts/components/component', 'contacts', [ 'title' => $form['call_title'] ?? '' ?: __( 'Liever direct bellen?', 'creators' ), 'phones' => true ] ); ?>
                </div>
            </div>

            <div class="col-lg-6 offset-lg-1 order-1 order-lg-2">
                <div id="aanvraag" class="request__card bg-white">
                    <?php if ( 'verzonden' === $status ) : ?>
                        <div class="request__thanks text-center">
                            <span class="request__check d-inline-flex align-items-center justify-content-center rounded-circle"><i class="fa-solid fa-check fa-lg" aria-hidden="true"></i></span>
                            <h2 class="display-3"><?php echo esc_html( $form['thanks_title'] ?? '' ?: __( 'Bedankt voor je aanvraag!', 'creators' ) ); ?></h2>
                            <p class="mb-0"><?php echo esc_html( $form['thanks_text'] ?? '' ?: __( 'We hebben je aanvraag ontvangen en nemen zo snel mogelijk contact met je op.', 'creators' ) ); ?></p>
                        </div>
                    <?php else : ?>
                        <div class="request__tabs d-flex" role="tablist">
                            <button type="button" class="request__tab flex-fill small is-active js-request-tab" role="tab" aria-selected="true" data-tab="plan"><?php esc_html_e( 'Kennismaking plannen', 'creators' ); ?></button>
                            <button type="button" class="request__tab flex-fill small js-request-tab" role="tab" aria-selected="false" data-tab="contact"><?php esc_html_e( 'Contact opnemen', 'creators' ); ?></button>
                        </div>

                        <?php if ( 'fout' === $status ) : ?>
                            <p class="request__error small" role="alert"><?php esc_html_e( 'Er ging iets mis bij het versturen. Probeer het opnieuw of bel ons even.', 'creators' ); ?></p>
                        <?php endif; ?>

                        <!-- Kennismaking plannen -->
                        <form class="request__form js-request-form" data-tab="plan" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
                            <input type="hidden" name="action" value="rumabouw_request">
                            <input type="hidden" name="type" value="plan">
                            <?php wp_nonce_field( 'rumabouw_request', 'request_nonce' ); ?>
                            <input type="text" name="website" class="request__honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

                            <div class="request__progress">
                                <span class="d-block font-monospace small text-uppercase"><?php esc_html_e( 'Stap', 'creators' ); ?> <span class="js-request-current">1</span> <?php esc_html_e( 'van', 'creators' ); ?> 4</span>
                                <span class="request__bar d-block"><span class="js-request-bar"></span></span>
                            </div>

                            <fieldset class="request__panel is-active" data-step="1">
                                <legend class="request__title display-3"><?php esc_html_e( 'Wat wil je laten doen?', 'creators' ); ?></legend>
                                <p class="request__hint small"><?php esc_html_e( 'Kies één of meer opties.', 'creators' ); ?></p>
                                <div class="request__options request__options--grid" data-required="<?php esc_attr_e( 'Kies minimaal één optie.', 'creators' ); ?>">
                                    <?php foreach ( $services as $service ) : ?>
                                        <label class="request__option d-flex align-items-center justify-content-between small">
                                            <span><?php echo esc_html( $service ); ?></span>
                                            <input type="checkbox" name="services[]" value="<?php echo esc_attr( $service ); ?>" class="request__input">
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </fieldset>

                            <fieldset class="request__panel" data-step="2">
                                <legend class="request__title display-3"><?php esc_html_e( 'Over je project', 'creators' ); ?></legend>
                                <p class="request__hint small"><?php esc_html_e( 'Een paar korte vragen, zodat we goed voorbereid zijn.', 'creators' ); ?></p>
                                <div class="request__fields">
                                    <label class="request__field d-block">
                                        <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'Plaats van het project', 'creators' ); ?></span>
                                        <input type="text" name="location" class="form-control" placeholder="<?php esc_attr_e( 'Bijv. Almelo', 'creators' ); ?>">
                                    </label>
                                    <div class="request__field">
                                        <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'Wanneer wil je starten?', 'creators' ); ?></span>
                                        <div class="request__options request__options--pills d-flex flex-wrap">
                                            <?php foreach ( [ 'Zo snel mogelijk', 'Binnen 3 maanden', 'Binnen 6 maanden', 'Nog onbekend' ] as $i => $option ) : ?>
                                                <label class="request__pill small">
                                                    <input type="radio" name="start" value="<?php echo esc_attr( $option ); ?>" class="request__input visually-hidden"<?php checked( 0, $i ); ?>>
                                                    <span><?php echo esc_html( $option ); ?></span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <label class="request__field d-block">
                                        <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'Vertel kort over je plannen', 'creators' ); ?></span>
                                        <textarea name="description" class="form-control" rows="4" placeholder="<?php esc_attr_e( 'Wat wil je laten bouwen of verbouwen?', 'creators' ); ?>"></textarea>
                                    </label>
                                </div>
                            </fieldset>

                            <fieldset class="request__panel" data-step="3">
                                <legend class="request__title display-3"><?php esc_html_e( 'Kennismaken', 'creators' ); ?></legend>
                                <p class="request__hint small"><?php esc_html_e( 'Hoe en wanneer maken we het liefst kennis?', 'creators' ); ?></p>
                                <div class="request__fields">
                                    <div class="request__field">
                                        <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'Voorkeur', 'creators' ); ?></span>
                                        <div class="request__options request__options--grid">
                                            <?php foreach ( [ 'Op de bouwlocatie', 'Op ons kantoor', 'Telefonisch', 'Videobellen' ] as $i => $option ) : ?>
                                                <label class="request__option d-flex align-items-center justify-content-between small">
                                                    <span><?php echo esc_html( $option ); ?></span>
                                                    <input type="radio" name="meeting" value="<?php echo esc_attr( $option ); ?>" class="request__input request__input--radio"<?php checked( 0, $i ); ?>>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <div class="request__field">
                                        <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'Voorkeursmoment', 'creators' ); ?></span>
                                        <div class="request__options request__options--pills d-flex flex-wrap">
                                            <?php foreach ( [ 'Ochtend', 'Middag', 'Avond', 'Maakt niet uit' ] as $i => $option ) : ?>
                                                <label class="request__pill small">
                                                    <input type="radio" name="moment" value="<?php echo esc_attr( $option ); ?>" class="request__input visually-hidden"<?php checked( 3, $i ); ?>>
                                                    <span><?php echo esc_html( $option ); ?></span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="request__panel" data-step="4">
                                <legend class="request__title display-3"><?php esc_html_e( 'Je gegevens', 'creators' ); ?></legend>
                                <p class="request__hint small"><?php esc_html_e( 'Dan nemen we zo snel mogelijk contact met je op.', 'creators' ); ?></p>
                                <div class="request__fields row g-3">
                                    <label class="request__field col-12">
                                        <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'Naam', 'creators' ); ?> *</span>
                                        <input type="text" name="name" class="form-control" autocomplete="name" required>
                                    </label>
                                    <label class="request__field col-sm-6">
                                        <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'E-mailadres', 'creators' ); ?> *</span>
                                        <input type="email" name="email" class="form-control" autocomplete="email" required>
                                    </label>
                                    <label class="request__field col-sm-6">
                                        <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'Telefoonnummer', 'creators' ); ?> *</span>
                                        <input type="tel" name="phone" class="form-control" autocomplete="tel" required>
                                    </label>
                                    <label class="request__check-label col-12 d-flex align-items-start small">
                                        <input type="checkbox" name="privacy" value="1" class="form-check-input flex-shrink-0" required>
                                        <span><?php esc_html_e( 'Ik ga akkoord met het verwerken van mijn gegevens om contact met mij op te nemen.', 'creators' ); ?></span>
                                    </label>
                                </div>
                            </fieldset>

                            <p class="request__error request__error--step small js-request-error" role="alert" hidden></p>

                            <div class="request__footer d-flex align-items-center justify-content-between">
                                <button type="button" class="request__back d-inline-flex align-items-center small js-request-prev" hidden>
                                    <i class="fa-solid fa-arrow-left fa-xs" aria-hidden="true"></i>
                                    <?php esc_html_e( 'Vorige', 'creators' ); ?>
                                </button>
                                <button type="button" class="btn btn-danger ms-auto js-request-next"><?php esc_html_e( 'Volgende', 'creators' ); ?></button>
                                <button type="submit" class="btn btn-danger ms-auto js-request-submit" hidden><?php esc_html_e( 'Aanvraag versturen', 'creators' ); ?></button>
                            </div>
                        </form>

                        <!-- Contact opnemen -->
                        <form class="request__form js-request-form" data-tab="contact" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" hidden>
                            <input type="hidden" name="action" value="rumabouw_request">
                            <input type="hidden" name="type" value="contact">
                            <?php wp_nonce_field( 'rumabouw_request', 'request_nonce' ); ?>
                            <input type="text" name="website" class="request__honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

                            <h2 class="request__title display-3"><?php esc_html_e( 'Stel je vraag', 'creators' ); ?></h2>
                            <p class="request__hint small"><?php esc_html_e( 'We reageren meestal binnen één werkdag.', 'creators' ); ?></p>
                            <div class="request__fields row g-3">
                                <label class="request__field col-12">
                                    <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'Naam', 'creators' ); ?> *</span>
                                    <input type="text" name="name" class="form-control" autocomplete="name" required>
                                </label>
                                <label class="request__field col-sm-6">
                                    <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'E-mailadres', 'creators' ); ?> *</span>
                                    <input type="email" name="email" class="form-control" autocomplete="email" required>
                                </label>
                                <label class="request__field col-sm-6">
                                    <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'Telefoonnummer', 'creators' ); ?></span>
                                    <input type="tel" name="phone" class="form-control" autocomplete="tel">
                                </label>
                                <label class="request__field col-12">
                                    <span class="request__label d-block small fw-semibold"><?php esc_html_e( 'Bericht', 'creators' ); ?> *</span>
                                    <textarea name="description" class="form-control" rows="4" required></textarea>
                                </label>
                            </div>
                            <div class="request__footer d-flex justify-content-end">
                                <button type="submit" class="btn btn-danger"><?php esc_html_e( 'Versturen', 'creators' ); ?></button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
