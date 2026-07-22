<?php
/**
 * Title: Medical hero
 * Slug: wordpress-kit/medical-hero
 * Categories: wordpress-kit, banner
 * Description: Premium private-clinic hero with appointment CTA and visual panel.
 *
 * @package WordPressKit
 */
?>
<!-- wp:group {"align":"full","className":"fk-section","style":{"spacing":{"padding":{"top":"72px","right":"24px","bottom":"72px","left":"24px"}}},"backgroundColor":"surface","layout":{"type":"constrained","wideSize":"1180px"}} -->
<div class="wp-block-group alignfull fk-section has-surface-background-color has-background" style="padding-top:72px;padding-right:24px;padding-bottom:72px;padding-left:24px"><!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"56px"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"56%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%"><!-- wp:paragraph {"className":"fk-eyebrow fk-kicker","style":{"typography":{"fontWeight":"700","fontSize":"13px"}},"textColor":"primary"} -->
<p class="fk-eyebrow fk-kicker has-primary-color has-text-color" style="font-size:13px;font-weight:700">Private clinic WordPress kit</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"fk-hero-title","style":{"typography":{"fontSize":"58px","lineHeight":"1.04","fontWeight":"700"}}} -->
<h1 class="wp-block-heading fk-hero-title" style="font-size:58px;font-weight:700;line-height:1.04">Modern medical websites that feel calm, premium, and easy to trust</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","lineHeight":"1.7"}},"textColor":"muted"} -->
<p class="has-muted-color has-text-color" style="font-size:19px;line-height:1.7">A reusable homepage system for dental clinics, diagnostics, family medicine, cosmetic clinics, and private healthcare practices.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"32px"},"blockGap":"12px"}}} -->
<div class="wp-block-buttons" style="margin-top:32px"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">Book an appointment</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#services">Explore services</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"className":"fk-chip-list","style":{"spacing":{"margin":{"top":"28px"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group fk-chip-list" style="margin-top:28px"><!-- wp:paragraph {"className":"fk-chip","fontSize":"small"} -->
<p class="fk-chip has-small-font-size">Same-day callbacks</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fk-chip","fontSize":"small"} -->
<p class="fk-chip has-small-font-size">Transparent pricing</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fk-chip","fontSize":"small"} -->
<p class="fk-chip has-small-font-size">Licensed specialists</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%"><!-- wp:image {"sizeSlug":"large","className":"fk-visual-frame"} -->
<figure class="wp-block-image size-large fk-visual-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/medical-suite.svg' ) ); ?>" alt="Abstract private clinic interface with appointment and service cards"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

