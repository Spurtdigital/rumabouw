<?php $header = get_field( 'header', 'option' ) ?: []; ?>
<header class="nav-bar">
    <div class="nav-bar__inner container d-flex align-items-center">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-bar__logo flex-shrink-0" aria-label="Ruma Bouw"></a>
        <div class="nav-bar__center js-nav-bar-center d-none d-lg-flex justify-content-center flex-grow-1">
            <nav class="js-nav-bar-menu" aria-label="Hoofdmenu">
                <?php creators_main_menu(); ?>
            </nav>
        </div>
        <?php if ( ! empty( $header['button']['url'] ) ) : ?>
            <a href="<?php echo esc_url( $header['button']['url'] ); ?>" class="nav-bar__button btn btn-danger flex-shrink-0 ms-auto ms-lg-0" target="<?php echo esc_attr( $header['button']['target'] ?: '_self' ); ?>"><?php echo esc_html( $header['button']['title'] ); ?></a>
        <?php endif; ?>
        <button type="button" class="nav-toggle js-nav-toggle flex-shrink-0 rounded-circle" aria-label="Menu openen" aria-controls="site-panel">
            <span class="nav-toggle__icon"><span></span></span>
        </button>
    </div>
</header>
