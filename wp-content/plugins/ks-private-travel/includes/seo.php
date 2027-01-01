<?php
/**
 * Search and AI-search essentials.
 *
 * 1. schema.org JSON-LD on every page: TravelAgency + WebSite site-wide, Person on
 *    About Me, BlogPosting on Postcards, TouristDestination / TouristTrip on
 *    destinations and experiences, FAQPage from the Contact page FAQ, BreadcrumbList.
 * 2. Meta description (from search-listings.php where the page has one), canonical (archives), Open Graph and Twitter tags, but only
 *    when no SEO plugin (Yoast, Rank Math, SEOPress, AIOSEO) is active.
 * 3. One schema graph only: if an SEO plugin is active, its own JSON-LD is switched
 *    off so search engines never see two competing Organization entities. Return
 *    false from the `kspt_output_schema` filter to keep the SEO plugin's instead.
 * 4. Sitemap, noindex and /llms.txt tidy-ups. robots.txt is left to WordPress
 *    (it already lists the sitemap); search results are noindexed instead of
 *    blocked, as Google advises against combining the two.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is a dedicated SEO plugin handling meta tags?
 */
function kspt_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Best plain-text description for the current view.
 */
function kspt_description() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$listed = kspt_listing_post();
	$cache  = $listed ? kspt_listing( $listed, 'description' ) : '';
	if ( '' !== $cache ) {
		return $cache;
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		if ( is_front_page() && ! has_excerpt( $post ) ) {
			$text = get_bloginfo( 'description' );
		}
	} elseif ( is_home() ) {
		$page = get_option( 'page_for_posts' );
		$text = $page ? get_the_excerpt( $page ) : get_bloginfo( 'description' );
	} else {
		$text = get_bloginfo( 'description' );
	}
	$text = trim( preg_replace( '/\s+/', ' ', (string) $text ) );
	// A bare tagline ("Travel Collection") makes a poor snippet; use the agency summary.
	if ( str_word_count( $text ) < 6 ) {
		$text = kspt_agency_summary();
	}
	$cache = wp_trim_words( $text, 30, '…' );
	return $cache;
}

/**
 * One-sentence summary of the business, used in schema, meta and llms.txt.
 *
 * @return string
 */
function kspt_agency_summary() {
	$who = kspt_opt( 'locality' ) ? 'a travel specialist based in ' . kspt_opt( 'locality' ) . ',' : 'a travel specialist';
	return 'Luxury, tailor-made holidays designed personally by Katherine Scott, ' . $who . ' with thirty years in the industry. Enquiry-led: every journey begins with a conversation.';
}

/**
 * The full trading name, "Katherine Scott Travel Collection".
 *
 * Google takes the site name over each result from the WebSite schema and og:site_name, so both
 * give the full name: other travel advisors are called Katherine Scott.
 *
 * @return string
 */
function kspt_site_name() {
	return trim( get_bloginfo( 'name' ) . ' ' . get_bloginfo( 'description' ) );
}

/**
 * Canonical URL for views WordPress core does not cover (posts page, archives).
 *
 * @return string
 */
function kspt_archive_canonical() {
	if ( is_home() ) {
		$base = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$base = get_term_link( get_queried_object() );
	} else {
		return '';
	}
	if ( is_wp_error( $base ) ) {
		return '';
	}
	$paged = (int) get_query_var( 'paged' );
	return $paged > 1 ? user_trailingslashit( trailingslashit( $base ) . 'page/' . $paged ) : $base;
}

/**
 * Best share image URL for the current view.
 */
function kspt_share_image() {
	$id  = is_singular() ? get_queried_object_id() : ( is_home() ? (int) get_option( 'page_for_posts' ) : (int) get_option( 'page_on_front' ) );
	$url = $id ? get_the_post_thumbnail_url( $id, 'large' ) : '';
	return $url ? $url : '';
}

/**
 * The agency node, referenced from everywhere else by @id.
 */
function kspt_agency_node() {
	$home = home_url( '/' );
	$node = array(
		'@type'       => 'TravelAgency',
		'@id'         => $home . '#agency',
		'name'        => kspt_site_name(),
		'url'         => $home,
		'description' => kspt_agency_summary(),
		'founder'     => array( '@id' => $home . '#katherine' ),
		'priceRange'  => '£££',
		'knowsAbout'  => array( 'Luxury travel', 'Tailor-made holidays', 'Honeymoons', 'Safari', 'Villa holidays', 'Luxury cruises' ),
	);
	if ( kspt_opt( 'company_name' ) ) {
		$node['legalName'] = kspt_opt( 'company_name' );
	}
	if ( kspt_opt( 'phone' ) ) {
		$node['telephone'] = kspt_phone_international();
	}
	if ( kspt_opt( 'email' ) ) {
		$node['email'] = kspt_opt( 'email' );
	}
	$address = array_filter(
		array(
			'@type'           => 'PostalAddress',
			'addressLocality' => kspt_towns()[0] ?? '',
			'addressRegion'   => kspt_opt( 'region' ),
			'addressCountry'  => kspt_opt( 'country' ),
		)
	);
	if ( count( $address ) > 1 ) {
		$node['address'] = $address;
	}
	// Local bases first (Harrogate, Leeds), then the whole country she sells to.
	$served = array();
	foreach ( kspt_towns() as $town ) {
		$served[] = array(
			'@type' => 'City',
			'name'  => $town,
		);
	}
	if ( kspt_opt( 'country' ) ) {
		$served[] = array(
			'@type' => 'Country',
			'name'  => 'GB' === strtoupper( kspt_opt( 'country' ) ) ? 'United Kingdom' : kspt_opt( 'country' ),
		);
	}
	if ( $served ) {
		$node['areaServed'] = $served;
	}
	if ( has_site_icon() ) {
		$node['logo'] = get_site_icon_url( 512 );
	}
	$img = kspt_share_image();
	if ( $img ) {
		$node['image'] = $img;
	}
	$same = kspt_social_profiles();
	if ( isset( $same['google'] ) ) {
		$node['hasMap'] = $same['google'];
	}
	unset( $same['linkedin'] ); // Katherine's own profile: it belongs to the Person below.
	if ( $same ) {
		$node['sameAs'] = array_values( $same );
	}
	return $node;
}

/**
 * Katherine as a Person.
 */
function kspt_person_node() {
	$home = home_url( '/' );
	$node = array(
		'@type'       => 'Person',
		'@id'         => $home . '#katherine',
		'name'        => 'Katherine Scott',
		'description' => 'Luxury travel specialist based in North Yorkshire, England, and founder of Katherine Scott Travel Collection.',
		'jobTitle'    => 'Founder and luxury travel specialist',
		'worksFor'    => array( '@id' => $home . '#agency' ),
		'url'         => home_url( '/about-me/' ),
		'knowsAbout'  => array( 'Luxury travel', 'Tailor-made itineraries', 'Destination expertise' ),
	);
	/**
	 * Filter the URL of Katherine's portrait (the theme supplies it).
	 *
	 * @param string $url Image URL.
	 */
	$image = (string) apply_filters( 'kspt_person_image', '' );
	if ( $image ) {
		$node['image'] = $image;
	}
	$same = array_values( array_intersect_key( kspt_social_profiles(), array_flip( array( 'linkedin', 'instagram', 'facebook' ) ) ) );
	if ( $same ) {
		$node['sameAs'] = $same;
	}
	return $node;
}

/**
 * Build the @graph for the current request.
 */
function kspt_graph() {
	$home  = home_url( '/' );
	$graph = array(
		kspt_agency_node(),
		kspt_person_node(),
		array(
			'@type'         => 'WebSite',
			'@id'           => $home . '#website',
			'url'           => $home,
			'name'          => kspt_site_name(),
			'alternateName' => get_bloginfo( 'name' ),
			'publisher'     => array( '@id' => $home . '#agency' ),
			'inLanguage'    => get_bloginfo( 'language' ),
		),
	);

	if ( ! is_singular() ) {
		return $graph;
	}

	$post  = get_queried_object();
	$url   = get_permalink( $post );
	$image = get_the_post_thumbnail_url( $post, 'large' );
	$desc  = kspt_description();
	$crumb = array( array( 'Home', $home ) );

	if ( 'post' === $post->post_type ) {
		$escapes = (int) get_option( 'page_for_posts' );
		if ( $escapes ) {
			$crumb[] = array( get_the_title( $escapes ), get_permalink( $escapes ) );
		}
		$graph[] = array_filter(
			array(
				'@type'            => 'BlogPosting',
				'@id'              => $url . '#article',
				'headline'         => get_the_title( $post ),
				'description'      => $desc,
				'image'            => $image,
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'author'           => array( '@id' => $home . '#katherine' ),
				'publisher'        => array( '@id' => $home . '#agency' ),
				'mainEntityOfPage' => $url,
				'inLanguage'       => get_bloginfo( 'language' ),
			)
		);
	} elseif ( 'ks_destination' === $post->post_type ) {
		$crumb[] = array( 'Destinations', home_url( '/destinations/' ) );
		$graph[] = array_filter(
			array(
				'@type'       => 'TouristDestination',
				'@id'         => $url . '#destination',
				'name'        => get_the_title( $post ),
				'description' => $desc,
				'image'       => $image,
				'url'         => $url,
				'provider'    => array( '@id' => $home . '#agency' ),
			)
		);
	} elseif ( 'ks_experience' === $post->post_type ) {
		$crumb[] = array( 'Experiences', home_url( '/experiences/' ) );
		$graph[] = array_filter(
			array(
				'@type'       => 'TouristTrip',
				'@id'         => $url . '#trip',
				'name'        => get_the_title( $post ),
				'description' => $desc,
				'image'       => $image,
				'url'         => $url,
				'provider'    => array( '@id' => $home . '#agency' ),
			)
		);
	} elseif ( 'page' === $post->post_type && 'about-me' === $post->post_name ) {
		$graph[] = array(
			'@type'      => 'AboutPage',
			'@id'        => $url . '#webpage',
			'url'        => $url,
			'name'       => get_the_title( $post ),
			'mainEntity' => array( '@id' => $home . '#katherine' ),
		);
	} elseif ( 'page' === $post->post_type && 'contact' === $post->post_name ) {
		$graph[] = array(
			'@type' => 'ContactPage',
			'@id'   => $url . '#webpage',
			'url'   => $url,
			'name'  => get_the_title( $post ),
			'about' => array( '@id' => $home . '#agency' ),
		);
		$faq     = kspt_faq_from_blocks( $post->post_content );
		if ( $faq ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'mainEntity' => $faq,
			);
		}
	}

	if ( ! is_front_page() ) {
		$crumb[] = array( get_the_title( $post ), $url );
		$items   = array();
		foreach ( $crumb as $i => $c ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $c[0],
				'item'     => $c[1],
			);
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $url . '#breadcrumb',
			'itemListElement' => $items,
		);
	}
	return $graph;
}

/**
 * Turn core/details blocks (class ks-faq) into FAQPage questions.
 *
 * @param string $content Post content.
 * @return array
 */
function kspt_faq_from_blocks( $content ) {
	$out = array();
	foreach ( parse_blocks( $content ) as $block ) {
		$stack = array( $block );
		while ( $stack ) {
			$b = array_pop( $stack );
			if ( 'core/details' === $b['blockName'] && false !== strpos( $b['attrs']['className'] ?? '', 'ks-faq' ) ) {
				if ( preg_match( '#<summary>(.*?)</summary>#s', $b['innerHTML'], $m ) ) {
					$answer = '';
					foreach ( $b['innerBlocks'] as $inner ) {
						$answer .= render_block( $inner );
					}
					$answer = trim( wp_strip_all_tags( $answer ) );
					// Draft answers ("Placeholder…") are never published as structured data.
					if ( '' !== $answer && 0 !== stripos( $answer, 'placeholder' ) ) {
						$out[] = array(
							'@type'          => 'Question',
							'name'           => wp_strip_all_tags( $m[1] ),
							'acceptedAnswer' => array(
								'@type' => 'Answer',
								'text'  => $answer,
							),
						);
					}
				}
			}
			foreach ( array_reverse( $b['innerBlocks'] ) as $inner ) { // Reversed, so questions come off the stack in page order.
				$stack[] = $inner;
			}
		}
	}
	return $out;
}

add_action(
	'wp_head',
	function () {
		if ( is_404() ) {
			return;
		}
		if ( apply_filters( 'kspt_output_schema', true ) ) {
			$json = wp_json_encode(
				array(
					'@context' => 'https://schema.org',
					'@graph'   => kspt_graph(),
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
			);
			echo '<script type="application/ld+json">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON_HEX_TAG makes it safe inside <script>.
		}

		if ( kspt_seo_plugin_active() ) {
			return;
		}
		$desc      = kspt_description();
		$title     = wp_get_document_title();
		$img       = kspt_share_image();
		$canonical = kspt_archive_canonical();
		$url       = is_singular() ? wp_get_canonical_url() : ( $canonical ? $canonical : home_url( '/' ) );
		if ( $canonical ) {
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
		}
		$tags = array(
			array( 'name', 'description', $desc ),
			array( 'property', 'og:type', is_singular( 'post' ) ? 'article' : 'website' ),
			array( 'property', 'og:site_name', kspt_site_name() ),
			array( 'property', 'og:title', $title ),
			array( 'property', 'og:description', $desc ),
			array( 'property', 'og:url', $url ),
			array( 'property', 'og:locale', str_replace( '-', '_', get_bloginfo( 'language' ) ) ),
			array( 'name', 'twitter:card', $img ? 'summary_large_image' : 'summary' ),
		);
		if ( $img ) {
			$tags[] = array( 'property', 'og:image', $img );
		}
		foreach ( $tags as $t ) {
			if ( '' !== $t[2] ) {
				printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $t[0] ), esc_attr( $t[1] ), esc_attr( $t[2] ) );
			}
		}
	},
	5
);

/*
 * One schema graph: silence the SEO plugin's JSON-LD while ours is on.
 * Their meta tags, canonicals and sitemaps keep working.
 */
add_action(
	'wp',
	function () {
		if ( ! apply_filters( 'kspt_output_schema', true ) ) {
			return;
		}
		add_filter( 'wpseo_json_ld_output', '__return_false' );       // Yoast SEO.
		add_filter( 'rank_math/json_ld', '__return_empty_array', 99 ); // Rank Math.
		add_filter( 'aioseo_schema_disable', '__return_true' );        // All in One SEO.
	}
);

/*
 * Search results, form result pages (?enquiry=) and prefilled forms (?interest=)
 * stay out of the index.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_search() || isset( $_GET['enquiry'] ) || isset( $_GET['interest'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

/*
 * Sitemap (core wp-sitemap.xml): no user sitemap, which would publish the admin
 * login name. Author archives are pointless on a one-person site, so they (and
 * ?author=N lookups) redirect to About Me.
 */
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
add_action(
	'template_redirect',
	function () {
		if ( is_author() ) {
			wp_safe_redirect( home_url( '/about-me/' ), 301 );
			exit;
		}
	}
);

/*
 * /llms.txt: a plain-text map of the site for AI assistants (llmstxt.org proposal).
 * Built from live content, so it never goes stale. Cheap to serve; benefit unproven.
 */
add_action(
	'parse_request',
	function () {
		$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH );
		if ( untrailingslashit( (string) wp_parse_url( home_url( '/llms.txt' ), PHP_URL_PATH ) ) !== $path || ! get_option( 'blog_public' ) ) {
			return;
		}
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'Cache-Control: public, max-age=3600' );
		echo kspt_llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput -- plain text, built from stripped strings.
		exit;
	}
);

/**
 * Markdown body for /llms.txt.
 *
 * @return string
 */
function kspt_llms_txt() {
	$clean    = function ( $text ) {
		return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
	};
	$out      = '# ' . $clean( get_bloginfo( 'name' ) . ' ' . get_bloginfo( 'description' ) ) . "\n\n";
	$out     .= '> ' . kspt_agency_summary() . " Not a booking site: clients enquire and Katherine designs each holiday personally.\n\n";
	$contact  = array_filter(
		array(
			kspt_opt( 'phone' ) ? 'Telephone: ' . kspt_phone_international() : '',
			kspt_opt( 'email' ) ? 'Email: ' . kspt_opt( 'email' ) : '',
			kspt_opt( 'locality' ) ? 'Based in: ' . kspt_based_in() : '',
			'Enquire: ' . home_url( '/contact/' ),
		)
	);
	$out     .= '- ' . implode( "\n- ", $contact ) . "\n";
	$sections = array(
		'Pages'        => 'page',
		'Destinations' => 'ks_destination',
		'Experiences'  => 'ks_experience',
		'Postcards'    => 'post',
	);
	foreach ( $sections as $label => $type ) {
		$posts = get_posts(
			array(
				'post_type'   => $type,
				'numberposts' => 50,
				'orderby'     => 'page' === $type ? 'menu_order title' : 'date',
				'order'       => 'page' === $type ? 'ASC' : 'DESC',
			)
		);
		if ( ! $posts ) {
			continue;
		}
		$out .= "\n## {$label}\n\n";
		foreach ( $posts as $p ) {
			$summary = $clean( $p->post_excerpt );
			$out    .= '- [' . $clean( get_the_title( $p ) ) . '](' . get_permalink( $p ) . ')' . ( $summary ? ': ' . $summary : '' ) . "\n";
		}
	}
	$social = kspt_social_profiles();
	if ( $social ) {
		$out .= "\n## Elsewhere\n\n- " . implode( "\n- ", $social ) . "\n";
	}
	return $out;
}
