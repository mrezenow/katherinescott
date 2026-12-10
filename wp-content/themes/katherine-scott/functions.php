<?php
/**
 * Katherine Scott Travel Collection theme.
 *
 * Presentation only. Content types, enquiries and structured data live in the
 * KS Travel Collection plugin so they survive a theme change.
 *
 * @package katherine-scott
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'responsive-embeds' );
		add_editor_style( 'assets/css/theme.css' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$ver = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'katherine-scott', get_theme_file_uri( 'assets/css/theme.css' ), array(), $ver );
		// Keeps the mobile burger working if the Interactivity API module is blocked or rewritten.
		wp_enqueue_script(
			'katherine-scott-nav',
			get_theme_file_uri( 'assets/js/nav-fallback.js' ),
			array(),
			$ver,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

/**
 * Preload the two fonts used above the fold so the hero renders without a flash.
 */
add_action(
	'wp_head',
	function () {
		foreach ( array( 'cormorant-garamond-latin-500-normal.woff2', 'jost-latin-400-normal.woff2' ) as $font ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
			);
		}
	},
	1
);

add_action(
	'init',
	function () {
		register_block_pattern_category( 'katherine-scott', array( 'label' => __( 'Katherine Scott', 'katherine-scott' ) ) );

		register_block_style(
			'core/group',
			array(
				'name'  => 'ks-card',
				'label' => __( 'Card', 'katherine-scott' ),
			)
		);
		register_block_style(
			'core/image',
			array(
				'name'  => 'ks-arch',
				'label' => __( 'Arch', 'katherine-scott' ),
			)
		);
	}
);

/**
 * Build an Unsplash CDN URL for a photo id at a given width.
 *
 * Draft only: these are hotlinked so the repo stays small. Before launch,
 * import them into the Media Library (see README) so WordPress can serve
 * responsive sizes from your own host.
 *
 * @param string $photo Unsplash file id, e.g. "photo-1612698093158-e07ac200d44e".
 * @param int    $width Requested width in pixels.
 * @return string
 */
function katherine_scott_img( $photo, $width = 2000 ) {
	return esc_url( 'https://images.unsplash.com/' . $photo . '?w=' . (int) $width . '&q=80&auto=format&fit=crop' );
}
