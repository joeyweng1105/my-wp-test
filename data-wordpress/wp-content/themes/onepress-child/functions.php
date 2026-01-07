<?php
add_action( 'wp_enqueue_scripts', 'onepress_child_enqueue_styles' );
function onepress_child_enqueue_styles() {
    wp_enqueue_style( 'onepress-child-style', get_stylesheet_uri(), array( 'onepress-style' ) );
}