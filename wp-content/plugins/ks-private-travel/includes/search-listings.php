<?php
/**
 * How each page is listed in Google and other search engines: its title and description.
 *
 * The theme shows Katherine's short, poetic lines ("Another world entirely.") on the page.
 * They make poor search listings, so each page has a separate title and description here.
 * They appear in search results, in the browser tab and when a link is shared, never on the page.
 *
 * Anything typed in the "Google listing" box of a page in wp-admin wins over the defaults
 * below. Nothing is written to the database, so an update cannot overwrite an edit.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default listings: "post type/slug" => array( title, description ).
 *
 * Titles say what the page offers first and the name last. Descriptions use only facts stated
 * on the page. Lengths are kept near 60 and 155 characters, beyond which Google tends to cut.
 *
 * @return array<string,array{0:string,1:string}>
 */
function kspt_listing_defaults() {
	return array(
		'home'                                         => array( 'Luxury Travel Agent in Harrogate | Katherine Scott', 'Katherine Scott is a luxury travel agent in Harrogate and Leeds. Tailor-made holidays, planned personally by one specialist with thirty years in travel.' ),
		'page/about-me'                                => array( 'About Katherine Scott | Luxury Travel Specialist, Yorkshire', 'Meet Katherine Scott: thirty years in travel, the last fifteen specialising in luxury. Based in North Yorkshire, she plans every holiday personally.' ),
		'page/experiences'                             => array( 'Luxury Tailor-Made Holiday Experiences | Katherine Scott', 'Honeymoons, family safaris, crewed yachts, villas, grand rail journeys, sporting events and more, each planned personally by Katherine Scott.' ),
		'page/destinations'                            => array( 'Luxury Holiday Destinations | Katherine Scott', 'Tailor-made luxury holidays in Europe, Africa, Asia, the Indian Ocean, the Americas, Australasia, the South Pacific and Antarctica.' ),
		'page/postcards'                               => array( 'Postcards: Luxury Travel Stories and Advice | Katherine Scott', 'Travel stories and practical advice from Katherine Scott, including the Maldives by seaplane, gorillas in Uganda and a family holiday in Puglia.' ),
		'page/testimonials'                            => array( 'Client Testimonials | Katherine Scott Travel Collection', 'What clients say about holidays planned by Katherine Scott, from a Kenyan safari and a Mauritius honeymoon to India, Egypt, Corfu and Lapland.' ),
		'page/contact'                                 => array( 'Contact Katherine Scott | Luxury Travel Agent, Harrogate', 'Plan your holiday with Katherine Scott by telephone, video call or, where possible, over coffee. No planning fee. Call 07805 756309 or send an enquiry.' ),

		'ks_destination/europe'                        => array( 'Luxury Holidays in Europe, Tailor-Made | Katherine Scott', 'Italian lakes, the Croatian coast, Greek islands, grand rail and the northern lights: luxury European holidays planned around you, with when to go.' ),
		'ks_destination/india-the-indian-ocean'        => array( 'Luxury Maldives, Sri Lanka & India Holidays | Katherine Scott', 'Maldives island hopping, Sri Lanka’s tea country and India’s palaces and tigers, planned by a specialist who shares her own journeys there.' ),
		'ks_destination/africa'                        => array( 'Luxury Africa Holidays & Safaris | Katherine Scott', 'The Great Migration, Victoria Falls, Kilimanjaro and Namibia’s dunes: luxury African safaris and holidays planned around you, with when to go.' ),
		'ks_destination/asia'                          => array( 'Luxury Asia Holidays, Tailor-Made | Katherine Scott', 'Kyoto in blossom, Angkor Wat, Halong Bay, Bhutan and Borneo’s orangutans: tailor-made luxury holidays in Asia, with the best months for each.' ),
		'ks_destination/south-pacific'                 => array( 'Luxury South Pacific & Bora Bora Holidays | Katherine Scott', 'Bora Bora, Fiji, Tonga and the Cook Islands: overwater bungalows, lagoons and whale season, with when to go and how long to allow.' ),
		'ks_destination/antarctica'                    => array( 'Luxury Antarctica Holidays & Voyages | Katherine Scott', 'Small expedition ships, penguins and Zodiac landings: what to expect in Antarctica, when to go, and how to sail or fly across the Drake Passage.' ),
		'ks_destination/central-south-america'         => array( 'Luxury South & Central America Holidays | Katherine Scott', 'Machu Picchu, the Galápagos, Patagonia, Iguazú Falls and Costa Rica: tailor-made luxury holidays, with the best months for each country.' ),
		'ks_destination/australia-new-zealand'         => array( 'Luxury Australia & New Zealand Holidays | Katherine Scott', 'The Great Barrier Reef, Uluru, Tasmania and New Zealand by road: tailor-made luxury holidays in Australia and New Zealand, with when to go.' ),
		'ks_destination/usa-canada'                    => array( 'Luxury USA & Canada Holidays | Katherine Scott', 'New England in autumn, New York, national parks, ranches and the Canadian Rockies: tailor-made luxury holidays across the USA and Canada.' ),

		'ks_experience/honeymoons-celebrations'        => array( 'Luxury Honeymoons, Tailor-Made | Katherine Scott', 'A luxury honeymoon planned around the two of you, from a beach villa with a private pool to a safari, by a specialist who handles every detail.' ),
		'ks_experience/family-safaris-adventures'      => array( 'Luxury Family Safaris | Katherine Scott', 'Family safaris for curious six-year-olds to grandparents: where to stay, when to go and how to combine bush and beach, planned by Katherine Scott.' ),
		'ks_experience/crewed-yachts-private-charters' => array( 'Crewed Yacht Charters & Gulet Holidays | Katherine Scott', 'Crewed yachts, catamarans and Turkish gulets in Greece, Croatia, Turkey and the Caribbean, with the right boat and crew for your party.' ),
		'ks_experience/villa-stays'                    => array( 'Luxury Villa Holidays | Katherine Scott', 'Private villas in Tuscany, Greece, Mallorca and Barbados for families and groups, with a chef and housekeeping or as little help as you like.' ),
		'ks_experience/grand-rail-journeys'            => array( 'Luxury Train Holidays & Rail Journeys | Katherine Scott', 'Venice Simplon-Orient-Express, Royal Scotsman, Rovos Rail, Maharajas’ Express and Rocky Mountaineer: which to choose, and when to travel.' ),
		'ks_experience/private-jets'                   => array( 'Private Jet Holidays | Katherine Scott', 'Fly privately to the Alps, the Greek islands or on safari. Katherine Scott arranges the jet, hotels, transfers and guides as one seamless journey.' ),
		'ks_experience/sporting-journeys-vip-events'   => array( 'Luxury Sports Travel & VIP Events | Katherine Scott', 'Grands Prix, Test cricket, rugby and Grand Slam tennis, with seats or hospitality, hotels and transfers arranged around the event.' ),
		'ks_experience/expedition-cruise'              => array( 'Luxury Expedition Cruises | Katherine Scott', 'Small-ship expedition cruises to Antarctica, Svalbard, the Galápagos and the Kimberley: why ship size matters, and when to go.' ),
		'ks_experience/ski'                            => array( 'Luxury Ski Holidays, Tailor-Made | Katherine Scott', 'Luxury ski holidays planned around your party: the right resort, chalet or hotel, with lift passes, instructors and childcare arranged before you go.' ),
		'ks_experience/wellness'                       => array( 'Luxury Wellness Holidays & Spa Retreats | Katherine Scott', 'Ayurveda in Kerala and Sri Lanka, hot springs in Japan and thermal spas in the Alps: how to choose between a wellness retreat and a resort.' ),

		'post/maldives-island-hopping'                 => array( 'Maldives Island Hopping: Is It Worth It? | Katherine Scott', '' ),
		'post/uganda-pearl-of-africa'                  => array( 'Uganda Gorilla Trekking and Safari | Katherine Scott', '' ),
		'post/it-pays-to-plan-in-puglia'               => array( 'Planning a Family Holiday in Puglia | Katherine Scott', '' ),
	);
}

/**
 * The listing title or description of one page: the edited one, else the default, else ''.
 *
 * @param WP_Post $post  Page, postcard, destination or experience.
 * @param string  $part  "title" or "description".
 * @param bool    $saved False to read the default only.
 * @return string
 */
function kspt_listing( $post, $part, $saved = true ) {
	$own = $saved ? trim( (string) get_post_meta( $post->ID, '_kspt_listing_' . $part, true ) ) : '';
	if ( '' !== $own ) {
		return $own;
	}
	$key      = (int) get_option( 'page_on_front' ) === $post->ID ? 'home' : $post->post_type . '/' . $post->post_name;
	$defaults = kspt_listing_defaults();
	return isset( $defaults[ $key ] ) ? $defaults[ $key ][ 'title' === $part ? 0 : 1 ] : '';
}

/**
 * The page whose listing applies to the current view, or null (archives, later pages, 404s).
 *
 * @return WP_Post|null
 */
function kspt_listing_post() {
	if ( is_singular() ) {
		$post = get_queried_object();
	} elseif ( is_home() && ! is_paged() ) {
		$post = get_post( (int) get_option( 'page_for_posts' ) );
	} else {
		$post = null;
	}
	return $post instanceof WP_Post ? $post : null;
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$post = kspt_listing_post();
		if ( '' !== (string) $title || ! $post || kspt_seo_plugin_active() ) {
			return $title;
		}
		return esc_html( kspt_listing( $post, 'title' ) ); // Blank leaves WordPress's own title.
	}
);

// Pages without a listing of their own: "Japan | Katherine Scott", to match the rest.
add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);

/*
 * The "Google listing" box on the edit screens.
 */
add_action(
	'add_meta_boxes',
	function ( $type ) {
		if ( in_array( $type, array( 'page', 'post', 'ks_destination', 'ks_experience' ), true ) && ! kspt_seo_plugin_active() ) {
			add_meta_box( 'kspt-listing', __( 'Google listing', 'ks-private-travel' ), 'kspt_listing_box', $type, 'normal', 'high' );
		}
	}
);

/**
 * Draw the box. A blank field shows the default in grey.
 *
 * @param WP_Post $post Page being edited.
 */
function kspt_listing_box( $post ) {
	wp_nonce_field( 'kspt_listing', 'kspt_listing_nonce' );
	echo '<p class="description">' . esc_html__( 'What people see in search results and in the browser tab. It does not appear on the page. Leave a field blank to use the text in grey.', 'ks-private-travel' ) . '</p>';
	printf(
		'<p><label for="kspt_listing_title"><strong>%1$s</strong></label><br><input type="text" class="large-text" id="kspt_listing_title" name="kspt_listing_title" value="%2$s" placeholder="%3$s"></p>',
		esc_html__( 'Title (up to about 60 characters)', 'ks-private-travel' ),
		esc_attr( get_post_meta( $post->ID, '_kspt_listing_title', true ) ),
		esc_attr( kspt_listing( $post, 'title', false ) )
	);
	printf(
		'<p><label for="kspt_listing_description"><strong>%1$s</strong></label><br><textarea class="large-text" rows="3" id="kspt_listing_description" name="kspt_listing_description" placeholder="%3$s">%2$s</textarea></p>',
		esc_html__( 'Description (up to about 155 characters)', 'ks-private-travel' ),
		esc_textarea( get_post_meta( $post->ID, '_kspt_listing_description', true ) ),
		esc_attr( kspt_listing( $post, 'description', false ) )
	);
}

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['kspt_listing_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kspt_listing_nonce'] ), 'kspt_listing' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		foreach ( array( 'title', 'description' ) as $part ) {
			$value = isset( $_POST[ 'kspt_listing_' . $part ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'kspt_listing_' . $part ] ) ) : '';
			if ( '' === $value ) {
				delete_post_meta( $post_id, '_kspt_listing_' . $part );
			} else {
				update_post_meta( $post_id, '_kspt_listing_' . $part, wp_slash( $value ) );
			}
		}
	}
);

/*
 * Category, tag, region and date lists repeat the Postcards page ("Uncategorized" was in the
 * sitemap), so they stay out of the index and the sitemap.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_category() || is_tag() || is_tax() || is_date() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'taxonomies' === $name ? false : $provider;
	},
	10,
	2
);

/*
 * Proof of ownership for Google Search Console and Bing Webmaster Tools. No cookies, no tracking.
 */
add_action(
	'wp_head',
	function () {
		foreach ( array(
			'google_verify' => 'google-site-verification',
			'bing_verify'   => 'msvalidate.01',
		) as $key => $name ) {
			if ( is_front_page() && kspt_opt( $key ) ) {
				printf( '<meta name="%1$s" content="%2$s">' . "\n", esc_attr( $name ), esc_attr( kspt_opt( $key ) ) );
			}
		}
	},
	4
);
