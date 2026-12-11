<?php
/**
 * Title: Testimonials carousel
 * Slug: katherine-scott/testimonials
 * Categories: katherine-scott
 * Description: Client testimonials carousel, fed from Testimonials in wp-admin.
 * Inserter: true
 *
 * @package katherine-scott
 */

?>
<!-- wp:group {"align":"full","className":"ks-testimonials","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"880px"}} -->
<div class="wp-block-group alignfull ks-testimonials has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:paragraph {"align":"center","className":"ks-eyebrow ks-eyebrow--dark"} -->
<p class="has-text-align-center ks-eyebrow ks-eyebrow--dark">Kind words</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">In my clients’ words</h2>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[ks_testimonials]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
