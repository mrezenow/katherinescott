<?php
/**
 * Title: Contact page content
 * Slug: katherine-scott/contact-page
 * Categories: katherine-scott
 * Description: Enquiry form beside contact details and common questions.
 * Inserter: true
 *
 * @package katherine-scott
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%">
<!-- wp:heading -->
<h2 class="wp-block-heading">Tell me about your next holiday</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>A few details are all I need to start. I will reply personally, usually within one working day, to arrange a time to talk.</p>
<!-- /wp:paragraph -->
<!-- wp:shortcode -->
[ks_enquiry_form]
<!-- /wp:shortcode -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ks-contact-card","backgroundColor":"slate","textColor":"sand","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group ks-contact-card has-sand-color has-slate-background-color has-text-color has-background" style="padding:var(--wp--preset--spacing--50)">
<!-- wp:heading {"level":3,"textColor":"white"} -->
<h3 class="wp-block-heading has-white-color has-text-color">Speak to Katherine</h3>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[ks_contact_details]
<!-- /wp:shortcode -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Consultations by phone, video call or, where possible, in person over coffee.</p>
<!-- /wp:paragraph -->
<!-- wp:shortcode -->
[ks_social_links]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"sand","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Before you get in touch</h2>
<!-- /wp:heading -->
<!-- wp:details {"className":"ks-faq"} -->
<details class="wp-block-details ks-faq"><summary>Do you charge a planning fee?</summary><!-- wp:paragraph --><p>Placeholder answer: Katherine to confirm her fee policy.</p><!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"ks-faq"} -->
<details class="wp-block-details ks-faq"><summary>How far ahead should I start planning?</summary><!-- wp:paragraph --><p>Placeholder answer: typical lead times for peak-season villas, safaris and school holidays.</p><!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"ks-faq"} -->
<details class="wp-block-details ks-faq"><summary>Is my holiday financially protected?</summary><!-- wp:paragraph --><p>I work through Select World Travel (ABTA 89917, IATA 9123382-2, ATOL 3262), which is also a member of AITO, the Specialist Travel Association. The protection that applies depends on what you book, so I will explain exactly what covers your holiday before you pay anything.</p><!-- /wp:paragraph --></details>
<!-- /wp:details -->
<!-- wp:details {"className":"ks-faq"} -->
<details class="wp-block-details ks-faq"><summary>Can you help with part of a trip I have already started planning?</summary><!-- wp:paragraph --><p>Placeholder answer.</p><!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
