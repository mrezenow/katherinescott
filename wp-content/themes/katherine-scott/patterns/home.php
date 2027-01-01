<?php
/**
 * Title: Home page
 * Slug: katherine-scott/home
 * Categories: katherine-scott
 * Description: Full home page: hero, introduction, experiences, destinations, how it works, testimonials, postcards.
 * Inserter: true
 *
 * @package katherine-scott
 */

$hero  = katherine_scott_img( 'photo-1612698093158-e07ac200d44e', 2400 );
$intro = get_theme_file_uri( 'assets/images/katherine-scott-800.webp' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $hero ); ?>","alt":"Colourful houses on the Amalfi cliffside above the sea","dimRatio":100,"customGradient":"linear-gradient(90deg,rgba(26,37,43,.80) 0%,rgba(26,37,43,.40) 55%,rgba(26,37,43,.08) 100%)","minHeight":88,"minHeightUnit":"vh","contentPosition":"center left","isDark":true,"align":"full","className":"ks-hero","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-cover alignfull is-dark has-custom-content-position is-position-center-left ks-hero" style="min-height:88vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(90deg,rgba(26,37,43,.80) 0%,rgba(26,37,43,.40) 55%,rgba(26,37,43,.08) 100%)"></span><img class="wp-block-cover__image-background" alt="Colourful houses on the Amalfi cliffside above the sea" src="<?php echo esc_url( $hero ); ?>" data-object-fit="cover" fetchpriority="high"/><div class="wp-block-cover__inner-container">
<!-- wp:group {"className":"ks-hero-copy","layout":{"type":"default"}} -->
<div class="wp-block-group ks-hero-copy">
<!-- wp:paragraph {"className":"ks-eyebrow"} -->
<p class="ks-eyebrow">Luxury travel agent · Harrogate</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"textColor":"white","fontSize":"display"} -->
<h1 class="wp-block-heading has-white-color has-text-color has-display-font-size">The Art of Travel</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ks-hero-lede","fontSize":"large"} -->
<p class="ks-hero-lede has-large-font-size">Thoughtfully planned luxury holidays, shaped entirely around you. Thirty years of travelling the world, now personally curated for you.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"ks-btn-hero","style":{"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","left":"2.75rem","right":"2.75rem"}}},"fontSize":"medium"} -->
<div class="wp-block-button ks-btn-hero"><a class="wp-block-button__link has-medium-font-size has-custom-font-size wp-element-button" href="/contact/" style="padding-top:1.25rem;padding-right:2.75rem;padding-bottom:1.25rem;padding-left:2.75rem">Start an enquiry</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%">
<!-- wp:paragraph {"className":"ks-eyebrow ks-eyebrow--dark"} -->
<p class="ks-eyebrow ks-eyebrow--dark">A personal approach</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Thirty years of travel, now one conversation at a time</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>After three decades designing holidays for some of the most discerning travellers, I have started Katherine Scott Travel Collection to do the part I love most: listening to my clients’ needs, and then building a journey that could only be yours.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>There is no booking engine here and no package to choose from. Every trip begins with a conversation and is shaped by my own knowledge of the places, experiences, stays and the people who help make them so special.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ks-signature"} -->
<p class="ks-signature">Katherine</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ks-dark-outline"} -->
<div class="wp-block-button is-style-outline ks-dark-outline"><a class="wp-block-button__link wp-element-button" href="/about-me/">More about me</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"large","className":"is-style-ks-arch"} -->
<figure class="wp-block-image size-large is-style-ks-arch"><img src="<?php echo esc_url( $intro ); ?>" alt="Katherine Scott, founder of Katherine Scott Travel Collection" style="aspect-ratio:4/5;object-fit:cover" loading="lazy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"sand","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","className":"ks-eyebrow ks-eyebrow--dark"} -->
<p class="has-text-align-center ks-eyebrow ks-eyebrow--dark">Ways to travel</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Experiences, not itineraries</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Whether it is a honeymoon in the Indian Ocean, a family safari or a slow journey by private train, each holiday is built around how you want to feel.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:query {"queryId":21,"query":{"perPage":3,"pages":0,"offset":0,"postType":"ks_experience","order":"asc","orderBy":"menu_order","inherit":false},"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-query alignwide" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<!-- wp:group {"className":"ks-card","layout":{"type":"default"}} -->
<div class="wp-block-group ks-card">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/4","sizeSlug":"large"} /-->
<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"x-large"} /-->
<!-- wp:post-excerpt {"moreText":"Discover more","excerptLength":22,"fontSize":"small"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:button {"className":"is-style-outline ks-dark-outline"} -->
<div class="wp-block-button is-style-outline ks-dark-outline"><a class="wp-block-button__link wp-element-button" href="/experiences/">All experiences</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"620px","justifyContent":"left"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"ks-eyebrow ks-eyebrow--dark"} -->
<p class="ks-eyebrow ks-eyebrow--dark">Where I know best</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Destinations</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Places I have returned to again and again, and know well enough to show you the side most visitors miss.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ks-dark-outline"} -->
<div class="wp-block-button is-style-outline ks-dark-outline"><a class="wp-block-button__link wp-element-button" href="/destinations/">All destinations</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:query {"queryId":22,"query":{"perPage":6,"pages":0,"offset":0,"postType":"ks_destination","order":"asc","orderBy":"menu_order","inherit":false},"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-query alignwide" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:post-template {"className":"ks-tiles","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"},"style":{"spacing":{"blockGap":"1.25rem"}}} -->
<!-- wp:group {"className":"ks-tile","layout":{"type":"default"}} -->
<div class="wp-block-group ks-tile">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5","sizeSlug":"large"} /-->
<!-- wp:group {"className":"ks-tile__text","layout":{"type":"default"}} -->
<div class="wp-block-group ks-tile__text">
<!-- wp:post-terms {"term":"ks_region","className":"ks-eyebrow"} /-->
<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"x-large"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"slate","textColor":"sand","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-sand-color has-slate-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:paragraph {"align":"center","className":"ks-eyebrow"} -->
<p class="has-text-align-center ks-eyebrow">How it works</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","textColor":"white"} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color">Planned by one person, from first call to safe return</h2>
<!-- /wp:heading -->
<!-- wp:columns {"align":"wide","className":"ks-steps","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide ks-steps" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"textColor":"gold-light"} -->
<h3 class="wp-block-heading has-gold-light-color has-text-color">The conversation</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We talk about how you like to travel, who is coming, what you loved last time and what you never want to repeat. No forms to wade through.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"textColor":"gold-light"} -->
<h3 class="wp-block-heading has-gold-light-color has-text-color">The design</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>I draft a journey with the hotels, guides and moments I would choose for you, explain why, and refine it until it feels exactly right.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3,"textColor":"gold-light"} -->
<h3 class="wp-block-heading has-gold-light-color has-text-color">The journey</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Everything is arranged before you leave, and I stay on hand while you travel. If anything changes, you call me, not a call centre.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"katherine-scott/testimonials"} /-->

<?php echo function_exists( 'kspt_local_section' ) ? kspt_local_section() : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- Block markup shipped with the plugin. ?>

<!-- wp:group {"align":"full","backgroundColor":"ivory","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-ivory-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:paragraph {"align":"center","className":"ks-eyebrow ks-eyebrow--dark"} -->
<p class="has-text-align-center ks-eyebrow ks-eyebrow--dark">From my travels</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Postcards</h2>
<!-- /wp:heading -->
<!-- wp:query {"queryId":23,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-query alignwide" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<!-- wp:group {"className":"ks-card","layout":{"type":"default"}} -->
<div class="wp-block-group ks-card">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"large"} /-->
<!-- wp:post-date {"className":"ks-meta"} /-->
<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"x-large"} /-->
<!-- wp:post-excerpt {"moreText":"Read the postcard","excerptLength":22,"fontSize":"small"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"enquire-band","tagName":"div","align":"full"} /-->
