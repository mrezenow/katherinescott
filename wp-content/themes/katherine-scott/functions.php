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
 * Preload the two faces used above the fold: Cormorant 500 (headings) and Jost 300 (body text, per theme.json).
 */
add_action(
	'wp_head',
	function () {
		foreach ( array( 'cormorant-garamond-latin-500-normal.woff2', 'jost-latin-300-normal.woff2' ) as $font ) {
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

/**
 * Dress the mobile menu overlay.
 *
 * The core Navigation overlay is a bare list of links. For the header menu
 * (class "ks-nav") this adds the brand lockup above the links and an enquiry
 * call to action plus social links below them. Both are hidden by CSS unless
 * the overlay is open, so the desktop menu is unchanged.
 */
add_filter(
	'render_block_core/navigation',
	function ( $html, $block ) {
		$class = $block['attrs']['className'] ?? '';
		if ( ! preg_match( '/(^|\s)ks-nav(\s|$)/', $class ) || 'never' === ( $block['attrs']['overlayMenu'] ?? 'mobile' ) ) {
			return $html;
		}
		if ( ! preg_match( '/<div\s+class="wp-block-navigation__responsive-container-content"[^>]*>/', $html, $m, PREG_OFFSET_CAPTURE ) ) {
			return $html;
		}
		$at = $m[0][1] + strlen( $m[0][0] );
		return substr_replace( $html, katherine_scott_menu_extras(), $at, 0 );
	},
	10,
	2
);

/**
 * Markup added inside the mobile menu overlay.
 *
 * Social icons come from the KS Travel Collection plugin (Settings → Travel
 * Collection); with no profiles saved, that row is simply left out.
 *
 * @return string
 */
function katherine_scott_menu_extras() {
	$home    = esc_url( home_url( '/' ) );
	$name    = esc_html( get_bloginfo( 'name' ) );
	$tagline = esc_html( get_bloginfo( 'description' ) );
	$social  = shortcode_exists( 'ks_social_links' ) ? do_shortcode( '[ks_social_links]' ) : '';
	$icons   = shortcode_exists( 'ks_contact_icons' ) ? do_shortcode( '[ks_contact_icons]' ) : ''; // The same three as the header, in the same place.

	$brand = '<div class="ks-menu-brand ks-brand">'
		. '<p class="ks-monogram"><a href="' . $home . '" aria-hidden="true" tabindex="-1">KS</a></p>'
		. '<p class="ks-wordmark"><a href="' . $home . '" rel="home">' . $name . '</a></p>'
		. ( $tagline ? '<p class="ks-tagline">' . $tagline . '</p>' : '' )
		. '</div>'
		. $icons;

	$foot = '<div class="ks-menu-foot">'
		. '<p class="ks-menu-note">' . esc_html__( 'Every journey begins with a conversation.', 'katherine-scott' ) . '</p>'
		. '<div class="wp-block-buttons"><div class="wp-block-button ks-btn-slate">'
		. '<a class="wp-block-button__link wp-element-button" href="' . esc_url( home_url( '/contact/#enquiry' ) ) . '">' . esc_html__( 'Begin your enquiry', 'katherine-scott' ) . '</a>'
		. '</div></div>'
		. $social
		. '</div>';

	return $brand . $foot;
}

/**
 * Katherine's portrait ships with the theme in three WebP widths. Give any image
 * block that uses it a srcset, so phones fetch the 480px file.
 */
add_filter(
	'render_block_core/image',
	function ( $html ) {
		if ( false === strpos( $html, 'assets/images/katherine-scott-800.webp' ) || false !== strpos( $html, 'srcset=' ) ) {
			return $html;
		}
		$set = array();
		foreach ( array( 480, 800, 1179 ) as $w ) {
			$set[] = esc_url( get_theme_file_uri( 'assets/images/katherine-scott-' . $w . '.webp' ) ) . ' ' . $w . 'w';
		}
		return preg_replace( '/<img\b/', '<img srcset="' . esc_attr( implode( ', ', $set ) ) . '" sizes="(max-width: 781px) 92vw, 40vw" width="1179" height="1798"', $html, 1 );
	}
);

/**
 * Use the portrait for Katherine in the structured data (schema.org Person).
 */
add_filter(
	'kspt_person_image',
	function () {
		return get_theme_file_uri( 'assets/images/katherine-scott.jpg' );
	}
);
