<?php
/**
 * Plugin Name:       WP Gutenberg Blocks
 * Plugin URI:        https://github.com/oiahamzayy/wp-gutenberg-blocks
 * Description:       Custom Gutenberg block library using the Block API v3. Server-side rendered blocks with PHP, block.json registration, and InnerBlocks support.
 * Version:           1.0.0
 * Author:            Hamza
 * Author URI:        https://github.com/oiahamzayy
 * License:           GPL-2.0+
 * Text Domain:       wpgb
 * Requires at least: 6.3
 * Requires PHP:      8.0
 */

defined( 'ABSPATH' ) || exit;

define( 'WPGB_VERSION', '1.0.0' );
define( 'WPGB_PATH', plugin_dir_path( __FILE__ ) );
define( 'WPGB_URL', plugin_dir_url( __FILE__ ) );

add_action( 'init', 'wpgb_register_blocks' );
add_action( 'init', 'wpgb_register_block_category' );

/**
 * Register all blocks from their block.json files.
 * Using register_block_type_from_metadata() per WP Block API v3.
 */
function wpgb_register_blocks(): void {
    $blocks = [
        'cta-banner',
        'testimonial',
        'feature-grid',
        'pricing-table',
        'team-member',
    ];

    foreach ( $blocks as $block ) {
        $path = WPGB_PATH . 'src/blocks/' . $block;

        if ( is_dir( $path ) ) {
            register_block_type_from_metadata( $path );
        }
    }
}

/**
 * Register a custom block category for our blocks.
 */
function wpgb_register_block_category(): void {
    add_filter( 'block_categories_all', function ( array $categories ): array {
        return array_merge(
            [
                [
                    'slug'  => 'wpgb',
                    'title' => __( 'Custom Blocks', 'wpgb' ),
                    'icon'  => 'layout',
                ],
            ],
            $categories
        );
    } );
}
