<?php
/**
 * Nitelite theme functions.
 *
 * @package Nitelite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function nitelite_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
}
add_action( 'after_setup_theme', 'nitelite_setup' );

/**
 * Enqueue theme styles.
 */
function nitelite_enqueue_styles() {
	wp_enqueue_style(
		'nitelite-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'nitelite_enqueue_styles' );

/**
 * Register block patterns.
 */
function nitelite_register_patterns() {
	register_block_pattern_category( 'nitelite', array(
		'label' => __( 'Nitelite', 'nitelite' ),
	) );
}
add_action( 'init', 'nitelite_register_patterns' );
