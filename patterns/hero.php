<?php
/**
 * Title: Hero
 * Slug: dw-theme/hero
 * Categories: dw-theme, banner
 * Description: Intro section for the one-page front page.
 *
 * @package dw-theme
 */

?>
<!-- wp:group {"tagName":"section","className":"dw-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group dw-hero" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"820px","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"dw-tag"} -->
		<p class="dw-tag">⚡ WordPress plugins · React apps · Experiments</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading">Giving the internet <span class="has-accent-color has-text-color">more power.</span></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
		<p class="has-muted-color has-text-color has-large-font-size">DigiWatts builds WordPress plugins, React apps and data tools, many of them for people who ride bikes and want more from their numbers.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#work">See the work</a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline","style":{"color":{"text":"var:preset|color|contrast"},"border":{"color":"var:preset|color|line","width":"1px"}}} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-text-color has-border-color wp-element-button" href="#contact" style="border-color:var(--wp--preset--color--line);border-width:1px;color:var(--wp--preset--color--contrast)">Get in touch</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
