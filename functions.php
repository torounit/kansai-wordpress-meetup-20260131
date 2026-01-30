<?php
/**
 * Theme functions and definitions
 *
 * @package Kansai_WordPress_Meetup
 */

namespace Kansai_WordPress_Meetup;

/**
 * Theme Setup
 */
class Theme_Setup {

	/**
	 *  Constructor
	 */
	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'setup' ) );
		add_action( 'enqueue_block_assets', array( $this, 'enqueue_block_assets' ) );
		add_filter( 'post_thumbnail_html', array( $this, 'post_thumbnail_html' ), 1 );
		add_filter( 'wp_img_tag_add_decoding_attr', array( $this, 'wp_img_tag_add_decoding_attr' ) );
	}

	/**
	 * Theme setup
	 */
	public function setup() {
		remove_theme_support( 'core-block-patterns' );
		set_post_thumbnail_size( 794, 416, true );
		add_image_size( 'medium_large', 794, 0 );
		add_image_size( '1208w', 1208, 0 );
		add_image_size( '1440w', 1440, 0 );

		add_image_size( '1280x670', 1280, 670, true );
	}

	/**
	 * Display default thumbnail image if no image is set.
	 *
	 * @param string $html Thumbnail HTML.
	 *
	 * @return string
	 */
	public function post_thumbnail_html( string $html ): string {
		if ( $html ) {
			return $html;
		}

		return '<img src="' . esc_url( get_template_directory_uri() ) . '/assets/images/no-image.webp" width="794" height="416" alt="" />';
	}

	/**
	 * Enqueue styles for the theme.
	 */
	public function enqueue_block_assets() {
		//phpcs:ignore
		wp_enqueue_style( 'yakuhanjp', 'https://cdn.jsdelivr.net/npm/yakuhanjp@4.1.1/dist/css/yakuhanjp_s.css', array(), null );
		//phpcs:ignore
		wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&family=Zen+Kaku+Gothic+Antique:wght@300;400;500;700;900&display=swap', array(), null );
		wp_enqueue_style( 'kansai-wordpress-meetup-20260131', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
	}

	/**
	 * Config decoding attribute to img tag.
	 *
	 * @return string
	 */
	public function wp_img_tag_add_decoding_attr(): string {
		return 'auto'; // async -> auto.
	}
}

new Theme_Setup();
