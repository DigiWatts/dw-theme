<?php
/**
 * Title: Projects
 * Slug: dw-theme/projects
 * Categories: dw-theme, featured
 * Description: Grid of showcased projects (plugins, apps), grouped by type.
 *
 * @package dw-theme
 */

$dw_groups = array(
	array(
		'title' => 'WordPress plugins',
		'intro' => 'Plugins built for real sites. Most are open source.',
		'items' => array(
			array(
				'tag'  => 'Plugin · React',
				'name' => 'GPX Hub',
				'desc' => 'Upload and manage GPX files from a React front end, backed by the WordPress REST API.',
				'url'  => '',
			),
			array(
				'tag'  => 'Plugin',
				'name' => 'Fantasy Cx',
				'desc' => 'Manage cyclocross race results and riders, with a REST API and WP-CLI commands.',
				'url'  => 'https://github.com/DigiWatts/fantasy-cx',
			),
			array(
				'tag'  => 'Plugin',
				'name' => 'IndieVelo Watts',
				'desc' => 'Add IndieVelo race results and data to any WordPress site.',
				'url'  => '',
			),
			array(
				'tag'  => 'Plugin · Admin',
				'name' => 'DW Last Modified',
				'desc' => 'Shows the last modified date, time and user in the admin for every post type, plus a shortcode for your content.',
				'url'  => 'https://github.com/DigiWatts/dw-last-modified',
			),
			array(
				'tag'  => 'Plugin · Tooling',
				'name' => 'Plugin Update Manager',
				'desc' => 'Securely manages GitHub tokens so private plugins can update straight from GitHub releases.',
				'url'  => 'https://github.com/DigiWatts/dw-plugin-update-manager',
			),
		),
	),
	array(
		'title' => 'The ride app',
		'intro' => 'A training platform for cyclists, built on WordPress and React.',
		'items' => array(
			array(
				'tag'  => 'Data · OAuth',
				'name' => 'Ride Data',
				'desc' => 'Stores FIT files, ride summaries and daily recovery check-ins, with OAuth 2.1 (PKCE) sign-in for the app.',
				'url'  => '',
			),
			array(
				'tag'  => 'AI',
				'name' => 'Ride Coach',
				'desc' => 'AI week planning, a review of last week and a coach chat, all based on your own rides, fitness and recovery.',
				'url'  => '',
			),
			array(
				'tag'  => 'Sync',
				'name' => 'Ride Intervals',
				'desc' => 'Syncs rides and wellness data from intervals.icu. Anything you enter by hand takes priority.',
				'url'  => '',
			),
		),
	),
);
?>
<!-- wp:group {"tagName":"section","anchor":"work","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group" id="work" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"720px","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"dw-tag"} -->
		<p class="dw-tag">01 — Work</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading">Things I've built</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<?php foreach ( $dw_groups as $dw_group ) : ?>
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $dw_group['title'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $dw_group['intro'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","minimumColumnWidth":"17rem"}} -->
		<div class="wp-block-group">
			<?php foreach ( $dw_group['items'] as $dw_item ) : ?>
			<!-- wp:group {"className":"dw-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"0.6rem"},"border":{"radius":"14px","width":"1px","color":"var:preset|color|line"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
			<div class="wp-block-group dw-card has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-width:1px;border-radius:14px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"className":"dw-tag"} -->
				<p class="dw-tag"><?php echo esc_html( $dw_item['tag'] ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":4,"fontSize":"large"} -->
				<h4 class="wp-block-heading has-large-font-size"><?php echo esc_html( $dw_item['name'] ); ?></h4>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $dw_item['desc'] ); ?></p>
				<!-- /wp:paragraph -->
				<?php if ( ! empty( $dw_item['url'] ) ) : ?>

				<!-- wp:paragraph {"className":"dw-card__links","fontSize":"small"} -->
				<p class="dw-card__links has-small-font-size"><a href="<?php echo esc_url( $dw_item['url'] ); ?>" target="_blank" rel="noreferrer noopener">View on GitHub →</a></p>
				<!-- /wp:paragraph -->
				<?php endif; ?>
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<?php endforeach; ?>
</section>
<!-- /wp:group -->
