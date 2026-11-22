<?php get_header(); ?>
<?php get_template_part( 'template-parts/components/component', 'page-hero' ); ?>

<?php
// Projectgegevens als balk onder de header
$details = get_field( 'details' ) ?: [];
$facts   = array_filter( [
    __( 'Dienst', 'creators' ) => implode( ', ', array_map( 'get_the_title', $details['services'] ?? [] ?: [] ) ),
    __( 'Plaats', 'creators' ) => $details['location'] ?? '',
    __( 'Jaar', 'creators' )   => $details['year'] ?? '',
] );
?>
<?php if ( $facts ) : ?>
    <section class="project-facts">
        <div class="container">
            <dl class="project-facts__list d-flex flex-wrap mb-0">
                <?php foreach ( $facts as $label => $value ) : ?>
                    <div class="project-facts__item">
                        <dt class="font-monospace small text-uppercase fw-normal"><?php echo esc_html( $label ); ?></dt>
                        <dd class="mb-0"><?php echo esc_html( $value ); ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>
    </section>
<?php endif; ?>

<?php get_template_part( 'template-parts/layouts/layout-builder' ); ?>

<?php get_footer(); ?>
