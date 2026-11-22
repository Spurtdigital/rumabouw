<?php
/**
 * Vaste aanspreekpunten: foto's, namen en tekst.
 * Args: title (optioneel) — vervangt de namen, text (optioneel) — tekst onder de namen,
 *       phones (optioneel) — toon naam + telefoonnummer als links onder de titel.
 */
$contacts = get_field( 'contacts', 'option' ) ?: [];

if ( ! $contacts ) {
    return;
}
?>
<div class="contacts d-flex align-items-center">
    <?php if ( array_filter( array_column( $contacts, 'image' ) ) ) : ?>
        <div class="contacts__images d-flex">
            <?php foreach ( $contacts as $row ) : ?>
                <?php echo wp_get_attachment_image( $row['image'] ?? 0, 'thumbnail', false, [ 'class' => 'contacts__image rounded-circle', 'alt' => $row['name'] ?? '' ] ); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="small lh-sm">
        <span class="d-block fw-semibold"><?php echo esc_html( $args['title'] ?? '' ?: implode( ' & ', array_filter( array_column( $contacts, 'name' ) ) ) ); ?></span>
        <?php if ( ! empty( $args['phones'] ) ) : ?>
            <span class="contacts__phones d-flex flex-wrap">
                <?php foreach ( $contacts as $row ) : if ( empty( $row['phone'] ) ) continue; ?>
                    <a href="<?php echo esc_attr( creators_tel( $row['phone'] ) ); ?>"><?php echo esc_html( trim( ( $row['name'] ?? '' ) . ' ' . $row['phone'] ) ); ?></a>
                <?php endforeach; ?>
            </span>
        <?php else : ?>
            <span class="d-block"><?php echo esc_html( $args['text'] ?? '' ?: ( 1 === count( $contacts ) ? ( $contacts[0]['role'] ?? '' ) : __( 'Je vaste aanspreekpunten', 'creators' ) ) ); ?></span>
        <?php endif; ?>
    </div>
</div>
