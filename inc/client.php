<?php

/**
 * Rumabouw specifieke functionaliteit
 */

function creators_remove_metabox() {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		remove_meta_box( 'wpseo_meta', 'post', 'normal' );
	}
}
add_action( 'add_meta_boxes', 'creators_remove_metabox', 11 );
