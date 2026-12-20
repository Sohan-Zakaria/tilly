<?php
/**
 * Tilly theme setup.
 *
 * @package tilly
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tilly_setup' ) ) {
	/**
	 * Declare theme support and editor styles.
	 */
	function tilly_setup() {
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'post-thumbnails' );

		$styles = array( 'style.css' );
		if ( class_exists( 'WooCommerce' ) ) {
			$styles[] = 'assets/css/woocommerce.css';
			$styles[] = 'assets/css/notices.css';
		}
		add_editor_style( $styles );
	}
}
add_action( 'after_setup_theme', 'tilly_setup' );

if ( ! function_exists( 'tilly_pattern_categories' ) ) {
	/**
	 * Register pattern categories.
	 */
	function tilly_pattern_categories() {
		register_block_pattern_category( 'tilly-store', array( 'label' => __( 'Tilly Store', 'tilly' ) ) );
		register_block_pattern_category( 'tilly-sections', array( 'label' => __( 'Tilly Sections', 'tilly' ) ) );
	}
}
add_action( 'init', 'tilly_pattern_categories' );

if ( ! function_exists( 'tilly_enqueue_styles' ) ) {
	/**
	 * Load front-end styles. Store styles load only when WooCommerce is active.
	 */
	function tilly_enqueue_styles() {
		$version = wp_get_theme( get_template() )->get( 'Version' );

		wp_enqueue_style( 'tilly-style', get_theme_file_uri( 'style.css' ), array(), $version );

		if ( class_exists( 'WooCommerce' ) ) {
			wp_enqueue_style( 'tilly-woocommerce', get_theme_file_uri( 'assets/css/woocommerce.css' ), array( 'tilly-style' ), $version );
			wp_enqueue_style( 'tilly-notices', get_theme_file_uri( 'assets/css/notices.css' ), array( 'tilly-style' ), $version );
		}

		// Let WordPress inline these small files to avoid extra requests.
		wp_style_add_data( 'tilly-style', 'path', get_theme_file_path( 'style.css' ) );
		wp_style_add_data( 'tilly-woocommerce', 'path', get_theme_file_path( 'assets/css/woocommerce.css' ) );
		wp_style_add_data( 'tilly-notices', 'path', get_theme_file_path( 'assets/css/notices.css' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'tilly_enqueue_styles' );

if ( ! function_exists( 'tilly_preload_body_font' ) ) {
	/**
	 * Preload the body font.
	 *
	 * @param array $resources Resources to preload.
	 * @return array
	 */
	function tilly_preload_body_font( $resources ) {
		$resources[] = array(
			'href'        => get_theme_file_uri( 'assets/fonts/inter-latin.woff2' ),
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		);
		return $resources;
	}
}
add_filter( 'wp_preload_resources', 'tilly_preload_body_font' );

if ( ! function_exists( 'tilly_shop_front_page_template' ) ) {
	/**
	 * When the WooCommerce Shop page is the site's front page, show the product
	 * grid instead of the home page layout, so the Shop menu link behaves.
	 *
	 * @param string[] $templates Template hierarchy for the front page.
	 * @return string[]
	 */
	function tilly_shop_front_page_template( $templates ) {
		if ( function_exists( 'is_shop' ) && is_shop() ) {
			return array( 'archive-product' );
		}
		return $templates;
	}
}
add_filter( 'front_page_template_hierarchy', 'tilly_shop_front_page_template' );
