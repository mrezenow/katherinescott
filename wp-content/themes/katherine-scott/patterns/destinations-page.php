<?php
/**
 * Title: Destinations page content
 * Slug: katherine-scott/destinations-page
 * Categories: katherine-scott
 * Description: Introduction and grid of every Destinations entry.
 * Inserter: true
 *
 * @package katherine-scott
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"className":"ks-lead"} -->
<p class="ks-lead">From the cliffs of the Amalfi Coast to the lagoons of French Polynesia, these are the places I know intimately: the right hotel, the right room, the right time of year. Each is a starting point; your holiday will be designed from scratch.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:query {"queryId":31,"query":{"perPage":24,"pages":0,"offset":0,"postType":"ks_destination","order":"asc","orderBy":"menu_order","inherit":false},"align":"wide"} -->
<div class="wp-block-query alignwide">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<!-- wp:group {"className":"ks-card","layout":{"type":"default"}} -->
<div class="wp-block-group ks-card">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5","sizeSlug":"large"} /-->
<!-- wp:post-terms {"term":"ks_region","className":"ks-eyebrow ks-eyebrow--dark"} /-->
<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"x-large"} /-->
<!-- wp:post-excerpt {"moreText":"Explore","excerptLength":26,"fontSize":"small"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
