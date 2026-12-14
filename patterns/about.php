<?php
/**
 * Title: About
 * Slug: dw-theme/about
 * Categories: dw-theme, about
 * Description: Short about section with a stack list.
 *
 * @package dw-theme
 */

?>
<!-- wp:group {"tagName":"section","anchor":"about","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}},"border":{"top":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group" id="about" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"55%"} -->
		<div class="wp-block-column" style="flex-basis:55%">
			<!-- wp:paragraph {"className":"dw-tag"} -->
			<p class="dw-tag">02 — About</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Small tools, built well.</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">DigiWatts is where I publish what I build: WordPress plugins, React apps and the occasional experiment. A lot of it comes from cycling, from race results to training data, but the goal is always the same: focused, well-tested software that does one job properly.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"45%"} -->
		<div class="wp-block-column" style="flex-basis:45%">
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"14px","width":"1px","color":"var:preset|color|line"}},"backgroundColor":"surface","layout":{"type":"default"}} -->
			<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-width:1px;border-radius:14px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"className":"dw-tag"} -->
				<p class="dw-tag">Stack</p>
				<!-- /wp:paragraph -->

				<!-- wp:list {"fontSize":"small","style":{"spacing":{"padding":{"left":"1.1rem"}}}} -->
				<ul style="padding-left:1.1rem" class="wp-block-list has-small-font-size">
					<!-- wp:list-item -->
					<li>WordPress: plugins, blocks, REST API, WP-CLI</li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li>React front ends on <code>@wordpress/scripts</code></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li>PHP 8, Composer, PHPUnit, PHPStan</li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li>OAuth 2.1, data sync, AI integrations</li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
