<?php
/**
 * Title: Offer carousel preview
 * Slug: wordpress-kit/switch-cards
 * Categories: wordpress-kit, call-to-action
 * Description: Three carousel-style sections for offers, campaigns, and process stories.
 *
 * @package WordPressKit
 */

$business_workspace = get_theme_file_uri( 'assets/images/business/business-workspace.jpg' );
$premium_showroom   = get_theme_file_uri( 'assets/images/business/premium-showroom.jpg' );
$strategy_session   = get_theme_file_uri( 'assets/images/business/strategy-session.jpg' );
?>

<!-- wp:group {"align":"full","className":"fk-switch-screen","layout":{"type":"constrained","wideSize":"1180px"}} -->
<div class="wp-block-group alignfull fk-switch-screen">
	<!-- wp:group {"align":"wide","className":"fk-kit-section-head","layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group alignwide fk-kit-section-head">
		<!-- wp:paragraph {"align":"center","className":"fk-eyebrow","fontSize":"small"} -->
		<p class="has-text-align-center fk-eyebrow has-small-font-size">Website section library</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center","level":1} -->
		<h1 class="wp-block-heading has-text-align-center">Choose a carousel style for your offer</h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center"} -->
		<p class="has-text-align-center">Use these layouts for launch campaigns, service packages, and step-by-step stories. Replace the photos and copy with the offer you want to show.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","className":"fk-carousel-demo fk-carousel-demo--hero","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide fk-carousel-demo fk-carousel-demo--hero">
		<!-- wp:group {"className":"fk-carousel-demo__label","layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group fk-carousel-demo__label">
			<!-- wp:paragraph -->
			<p>Variant 01</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Hero campaign</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"fk-scroll-carousel fk-scroll-carousel--hero","layout":{"type":"default"}} -->
		<div class="wp-block-group fk-scroll-carousel fk-scroll-carousel--hero">
			<!-- wp:group {"anchor":"hero-offer","className":"fk-scroll-carousel__slide fk-scroll-carousel__slide--hero","layout":{"type":"default"}} -->
			<div id="hero-offer" class="wp-block-group fk-scroll-carousel__slide fk-scroll-carousel__slide--hero">
				<!-- wp:image {"sizeSlug":"large","className":"fk-scroll-carousel__image"} -->
				<figure class="wp-block-image size-large fk-scroll-carousel__image"><img src="<?php echo esc_url( $business_workspace ); ?>" alt="Business meeting scene for a hero offer"/></figure>
				<!-- /wp:image -->

				<!-- wp:group {"className":"fk-scroll-carousel__content","layout":{"type":"constrained","contentSize":"560px"}} -->
				<div class="wp-block-group fk-scroll-carousel__content">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Launch a premium first impression</h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph -->
					<p>A full-bleed image slide with a calm liquid-glass offer card for product, service, portfolio, or campaign pages.</p>
					<!-- /wp:paragraph -->

					<!-- wp:buttons -->
					<div class="wp-block-buttons"><!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">View demo</a></div>
					<!-- /wp:button -->

					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#details">See details</a></div>
					<!-- /wp:button --></div>
					<!-- /wp:buttons -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"anchor":"hero-launch","className":"fk-scroll-carousel__slide fk-scroll-carousel__slide--hero","layout":{"type":"default"}} -->
			<div id="hero-launch" class="wp-block-group fk-scroll-carousel__slide fk-scroll-carousel__slide--hero">
				<!-- wp:image {"sizeSlug":"large","className":"fk-scroll-carousel__image"} -->
				<figure class="wp-block-image size-large fk-scroll-carousel__image"><img src="<?php echo esc_url( $premium_showroom ); ?>" alt="Premium product showroom scene for a service launch"/></figure>
				<!-- /wp:image -->

				<!-- wp:group {"className":"fk-scroll-carousel__content","layout":{"type":"constrained","contentSize":"560px"}} -->
				<div class="wp-block-group fk-scroll-carousel__content">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Promote a focused business offer</h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph -->
					<p>The same structure can support product launches, event pages, service offers, portfolios, and consulting demos.</p>
					<!-- /wp:paragraph -->

					<!-- wp:buttons -->
					<div class="wp-block-buttons"><!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#services">Open offer</a></div>
					<!-- /wp:button -->

					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#details">See details</a></div>
					<!-- /wp:button --></div>
					<!-- /wp:buttons -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons {"className":"fk-scroll-carousel__dots","layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons fk-scroll-carousel__dots"><!-- wp:button {"className":"fk-scroll-dot"} -->
		<div class="wp-block-button fk-scroll-dot"><a class="wp-block-button__link wp-element-button" href="#hero-offer">1</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"fk-scroll-dot"} -->
		<div class="wp-block-button fk-scroll-dot"><a class="wp-block-button__link wp-element-button" href="#hero-launch">2</a></div>
		<!-- /wp:button --></div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","className":"fk-carousel-demo fk-carousel-demo--cards","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide fk-carousel-demo fk-carousel-demo--cards">
		<!-- wp:group {"className":"fk-carousel-demo__label","layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group fk-carousel-demo__label">
			<!-- wp:paragraph -->
			<p>Variant 02</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Offer cards</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"fk-scroll-carousel fk-scroll-carousel--cards","layout":{"type":"default"}} -->
		<div class="wp-block-group fk-scroll-carousel fk-scroll-carousel--cards">
			<!-- wp:group {"anchor":"offer-package","className":"fk-scroll-carousel__slide fk-scroll-carousel__slide--card","layout":{"type":"constrained"}} -->
			<div id="offer-package" class="wp-block-group fk-scroll-carousel__slide fk-scroll-carousel__slide--card">
				<!-- wp:image {"sizeSlug":"large","className":"fk-scroll-carousel__image"} -->
				<figure class="wp-block-image size-large fk-scroll-carousel__image"><img src="<?php echo esc_url( $strategy_session ); ?>" alt="Business strategy table for a service package card"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Service package with a clear benefit</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Good for bundles, retainers, starter offers, seasonal promos, and compact commercial cards.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">Choose package</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#details">Conditions</a></div>
				<!-- /wp:button --></div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"anchor":"offer-bundle","className":"fk-scroll-carousel__slide fk-scroll-carousel__slide--card","layout":{"type":"constrained"}} -->
			<div id="offer-bundle" class="wp-block-group fk-scroll-carousel__slide fk-scroll-carousel__slide--card">
				<!-- wp:image {"sizeSlug":"large","className":"fk-scroll-carousel__image"} -->
				<figure class="wp-block-image size-large fk-scroll-carousel__image"><img src="<?php echo esc_url( $business_workspace ); ?>" alt="Client handshake scene for a consultation offer"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Multiple services in one scenario</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Use this shape for audits, onboarding, creative packages, productized services, or consulting retainers.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">Build package</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#scenario">See scenario</a></div>
				<!-- /wp:button --></div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"anchor":"offer-limited","className":"fk-scroll-carousel__slide fk-scroll-carousel__slide--card","layout":{"type":"constrained"}} -->
			<div id="offer-limited" class="wp-block-group fk-scroll-carousel__slide fk-scroll-carousel__slide--card">
				<!-- wp:image {"sizeSlug":"large","className":"fk-scroll-carousel__image"} -->
				<figure class="wp-block-image size-large fk-scroll-carousel__image"><img src="<?php echo esc_url( $premium_showroom ); ?>" alt="Premium showroom image for a limited offer"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Limited offer without pressure</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Works for soft discounts, installment messaging, bonuses, new client entry points, and portfolio promos.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#offer">Show offer</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#details">Details</a></div>
				<!-- /wp:button --></div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons {"className":"fk-scroll-carousel__dots","layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons fk-scroll-carousel__dots"><!-- wp:button {"className":"fk-scroll-dot"} -->
		<div class="wp-block-button fk-scroll-dot"><a class="wp-block-button__link wp-element-button" href="#offer-package">1</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"fk-scroll-dot"} -->
		<div class="wp-block-button fk-scroll-dot"><a class="wp-block-button__link wp-element-button" href="#offer-bundle">2</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"fk-scroll-dot"} -->
		<div class="wp-block-button fk-scroll-dot"><a class="wp-block-button__link wp-element-button" href="#offer-limited">3</a></div>
		<!-- /wp:button --></div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","className":"fk-carousel-demo fk-carousel-demo--process","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide fk-carousel-demo fk-carousel-demo--process">
		<!-- wp:group {"className":"fk-carousel-demo__label","layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group fk-carousel-demo__label">
			<!-- wp:paragraph -->
			<p>Variant 03</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Story / process</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"fk-scroll-carousel fk-scroll-carousel--process","layout":{"type":"default"}} -->
		<div class="wp-block-group fk-scroll-carousel fk-scroll-carousel--process">
			<!-- wp:media-text {"anchor":"process-step-one","mediaPosition":"right","mediaType":"image","mediaUrl":"<?php echo esc_url( $strategy_session ); ?>","className":"fk-scroll-carousel__slide fk-scroll-carousel__slide--process"} -->
			<div id="process-step-one" class="wp-block-media-text alignwide has-media-on-the-right is-stacked-on-mobile fk-scroll-carousel__slide fk-scroll-carousel__slide--process"><div class="wp-block-media-text__content">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Explain what the customer gets first</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>This story pattern fits onboarding, delivery steps, before-after logic, and high-value business offers.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#start">Start journey</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#steps">Steps</a></div>
				<!-- /wp:button --></div>
				<!-- /wp:buttons -->
			</div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( $strategy_session ); ?>" alt="Planning table for the first step of a service process"/></figure></div>
			<!-- /wp:media-text -->

			<!-- wp:media-text {"anchor":"process-step-two","mediaPosition":"right","mediaType":"image","mediaUrl":"<?php echo esc_url( $premium_showroom ); ?>","className":"fk-scroll-carousel__slide fk-scroll-carousel__slide--process"} -->
			<div id="process-step-two" class="wp-block-media-text alignwide has-media-on-the-right is-stacked-on-mobile fk-scroll-carousel__slide fk-scroll-carousel__slide--process"><div class="wp-block-media-text__content">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Show the next step and reduce uncertainty</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Replace this with a consultation, estimate, product demo, discovery call, or next-step briefing.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons"><!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#continue">Continue</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#next">What comes next</a></div>
				<!-- /wp:button --></div>
				<!-- /wp:buttons -->
			</div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( $premium_showroom ); ?>" alt="Premium product scene for a consultation step"/></figure></div>
			<!-- /wp:media-text -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons {"className":"fk-scroll-carousel__dots","layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons fk-scroll-carousel__dots"><!-- wp:button {"className":"fk-scroll-dot"} -->
		<div class="wp-block-button fk-scroll-dot"><a class="wp-block-button__link wp-element-button" href="#process-step-one">1</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"fk-scroll-dot"} -->
		<div class="wp-block-button fk-scroll-dot"><a class="wp-block-button__link wp-element-button" href="#process-step-two">2</a></div>
		<!-- /wp:button --></div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
