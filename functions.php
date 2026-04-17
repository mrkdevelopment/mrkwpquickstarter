<?php
/**
 * Setup Child Theme Styles
 */
function mrkwpquickstarter_enqueue_styles() {
	wp_enqueue_style( 'mrkwpquickstarter-style', get_stylesheet_directory_uri() . '/style.css', false, '1.0.1' );
}
add_action( 'wp_enqueue_scripts', 'mrkwpquickstarter_enqueue_styles', 20 );



// Set custom font sizes.
add_filter( 'kadence_blocks_variable_font_sizes', 'change_kadence_blocks_variable_font_sizes', 15 );

function change_kadence_blocks_variable_font_sizes() {
    return array(
        'sm'   => 'clamp(1rem, 1rem + ((1vw - 0.2rem) * 0.227), 1.125rem)',
        'md'   => 'clamp(1.125rem, 1.125rem + ((1vw - 0.2rem) * 0.682), 1.5rem)',
        'lg'   => 'clamp(1.25rem, 1.25rem + ((1vw - 0.2rem) * 1.818), 2.25rem)',
        'xl'   => 'clamp(1.5rem, 1.5rem + ((1vw - 0.2rem) * 2.045), 2.625rem)',
        'xxl'  => 'clamp(2rem, 2rem + ((1vw - 0.2rem) * 3.636), 4rem)',
        'xxxl' => 'clamp(2.2rem, 2.2rem + ((1vw - 0.2rem) * 3.636), 4.4rem)',
    );
}