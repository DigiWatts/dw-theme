<?php
/**
 * Title: Contact
 * Slug: dw-theme/contact
 * Categories: dw-theme, call-to-action
 * Description: Contact call to action.
 *
 * @package dw-theme
 */

?>
<!-- wp:group {"tagName":"section","anchor":"contact","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group" id="contact" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"20px","width":"1px","color":"var:preset|color|line"}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"640px"}} -->
	<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-width:1px;border-radius:20px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
		<!-- wp:paragraph {"align":"center","className":"dw-tag"} -->
		<p class="has-text-align-center dw-tag">03 — Contact</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center"} -->
		<h2 class="wp-block-heading has-text-align-center">Got an idea that needs some power?</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
		<p class="has-text-align-center has-muted-color has-text-color">Questions about a plugin, a bug to report, or a project to talk through. Get in touch.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Contact me</a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline","style":{"color":{"text":"var:preset|color|contrast"},"border":{"color":"var:preset|color|line","width":"1px"}}} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-text-color has-border-color wp-element-button" href="https://github.com/DigiWatts" target="_blank" rel="noreferrer noopener" style="border-color:var(--wp--preset--color--line);border-width:1px;color:var(--wp--preset--color--contrast)">GitHub</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
