<?php
/**
 * Serves theme updates from the DigiWatts/dw-theme GitHub releases.
 *
 * @package dw-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Offers the latest GitHub release of the theme on the Dashboard → Updates and
 * Themes screens, and installs it like any other theme update.
 *
 * The `Update URI` header in style.css stops wordpress.org from answering update
 * checks for this slug, and makes core fire `update_themes_github.com` instead.
 *
 * The repository is public, so the releases API is queried unauthenticated and
 * core downloads the release zip itself. No token is needed.
 */
class DW_Theme_Updater {

	/**
	 * The repository releases are published from.
	 */
	const REPO = 'DigiWatts/dw-theme';

	/**
	 * The release asset to install, built by bin/build.sh. It unpacks to a
	 * top-level dw-theme/ folder, which is what core needs to replace the
	 * installed theme in place. GitHub's source archives unpack to
	 * dw-theme-{version}/ instead, so a release without this asset is treated
	 * as no release at all.
	 */
	const ASSET = 'dw-theme.zip';

	/**
	 * Site transient holding the latest release.
	 */
	const CACHE_KEY = 'dw_theme_release';

	/**
	 * How long a successful lookup is cached, in seconds.
	 */
	const CACHE_TTL = 12 * HOUR_IN_SECONDS;

	/**
	 * How long a failed lookup is cached, in seconds. Unauthenticated GitHub
	 * allows 60 requests an hour per IP, which on shared hosting isn't this
	 * site's alone, so a rate-limited or unreachable API is not re-queried on
	 * every admin page load.
	 */
	const FAILURE_TTL = HOUR_IN_SECONDS;

	/**
	 * Directory name of the installed theme, which is the key core uses for it.
	 *
	 * @var string
	 */
	private $stylesheet;

	/**
	 * Registers the hooks.
	 *
	 * @param string $stylesheet Directory name of the installed theme.
	 */
	public function __construct( $stylesheet ) {
		$this->stylesheet = $stylesheet;

		add_filter( 'update_themes_github.com', array( $this, 'check_for_update' ), 10, 3 );
		add_filter( 'upgrader_source_selection', array( $this, 'fix_source_dir' ), 10, 4 );
		add_action( 'upgrader_process_complete', array( $this, 'flush_cache_after_update' ), 10, 2 );
	}

	/**
	 * Answers core's update check for this theme.
	 *
	 * Returned whether or not the release is newer: core compares the versions
	 * itself and files the result under `response` or `no_update`, and the
	 * `no_update` entry is what makes the auto-update toggle appear.
	 *
	 * @param array|false $update           Update data from an earlier callback, or false.
	 * @param array       $theme_data       Headers of the theme being checked.
	 * @param string      $theme_stylesheet Directory name of the theme being checked.
	 * @return array|false
	 */
	public function check_for_update( $update, $theme_data, $theme_stylesheet ) {
		// The filter fires for every theme whose Update URI points at github.com.
		if ( $theme_stylesheet !== $this->stylesheet ) {
			return $update;
		}

		$release = $this->get_release();

		if ( ! $release ) {
			return $update;
		}

		return array(
			'theme'        => $this->stylesheet,
			'version'      => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'requires'     => isset( $theme_data['RequiresWP'] ) ? $theme_data['RequiresWP'] : '',
			'requires_php' => isset( $theme_data['RequiresPHP'] ) ? $theme_data['RequiresPHP'] : '',
		);
	}

	/**
	 * Makes the unpacked release land in the installed theme's directory, in
	 * case that directory isn't named dw-theme. Otherwise core would install a
	 * second copy next to it.
	 *
	 * @param string|WP_Error $source        Path to the unpacked package.
	 * @param string          $remote_source Path to the directory the package was unpacked into.
	 * @param WP_Upgrader     $upgrader      The upgrader instance.
	 * @param array           $hook_extra    Details of what is being upgraded.
	 * @return string|WP_Error
	 */
	public function fix_source_dir( $source, $remote_source, $upgrader, $hook_extra = array() ) {
		global $wp_filesystem;

		if ( is_wp_error( $source ) || ! isset( $hook_extra['theme'] ) || $hook_extra['theme'] !== $this->stylesheet ) {
			return $source;
		}

		$corrected = trailingslashit( $remote_source ) . $this->stylesheet . '/';

		if ( untrailingslashit( $source ) === untrailingslashit( $corrected ) ) {
			return $source;
		}

		if ( ! $wp_filesystem || ! $wp_filesystem->move( $source, $corrected ) ) {
			return new WP_Error( 'dw_theme_rename_failed', __( 'The theme update could not be moved into place.', 'dw-theme' ) );
		}

		return $corrected;
	}

	/**
	 * Drops the cached release once the theme has been updated.
	 *
	 * Core reports a single update (including auto-updates) under `theme` and a
	 * bulk update under `themes`.
	 *
	 * @param WP_Upgrader $upgrader   The upgrader that ran.
	 * @param array       $hook_extra Details of what was upgraded.
	 */
	public function flush_cache_after_update( $upgrader, $hook_extra ) {
		if ( ! isset( $hook_extra['action'], $hook_extra['type'] ) || 'update' !== $hook_extra['action'] || 'theme' !== $hook_extra['type'] ) {
			return;
		}

		$updated = isset( $hook_extra['themes'] ) ? (array) $hook_extra['themes'] : array();

		if ( isset( $hook_extra['theme'] ) ) {
			$updated[] = $hook_extra['theme'];
		}

		if ( in_array( $this->stylesheet, $updated, true ) ) {
			delete_site_transient( self::CACHE_KEY );
		}
	}

	/**
	 * The latest published release, from cache where possible.
	 *
	 * @return array|false Keys are version, package and url.
	 */
	private function get_release() {
		$cached = $this->is_forced_check() ? false : get_site_transient( self::CACHE_KEY );

		if ( is_array( $cached ) ) {
			return $cached;
		}

		// A failed lookup is cached as an empty string.
		if ( '' === $cached ) {
			return false;
		}

		$release = $this->fetch_release();

		set_site_transient( self::CACHE_KEY, $release ? $release : '', $release ? self::CACHE_TTL : self::FAILURE_TTL );

		return $release;
	}

	/**
	 * Requests the latest release from the GitHub API. The `latest` endpoint
	 * already leaves out drafts and prereleases.
	 *
	 * @return array|false Release data, or false if none is usable.
	 */
	private function fetch_release() {
		$response = wp_remote_get(
			'https://api.github.com/repos/' . self::REPO . '/releases/latest',
			array(
				'timeout' => 10,
				'headers' => array(
					'Accept'               => 'application/vnd.github+json',
					'X-GitHub-Api-Version' => '2022-11-28',
				),
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return false;
		}

		$release = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( ! is_array( $release ) || empty( $release['tag_name'] ) || empty( $release['assets'] ) || ! is_array( $release['assets'] ) ) {
			return false;
		}

		// Core installs whatever package it's handed, so only a download from
		// this repository's releases is accepted.
		$prefix = 'https://github.com/' . self::REPO . '/releases/download/';

		foreach ( $release['assets'] as $asset ) {
			if ( ! isset( $asset['name'], $asset['browser_download_url'] ) || self::ASSET !== $asset['name'] ) {
				continue;
			}

			$package = (string) $asset['browser_download_url'];

			if ( 0 !== strpos( $package, $prefix ) ) {
				continue;
			}

			return array(
				// Tags have no leading v, but one is tolerated on a hand-cut tag.
				'version' => ltrim( (string) $release['tag_name'], 'vV' ),
				'package' => $package,
				'url'     => isset( $release['html_url'] ) ? (string) $release['html_url'] : 'https://github.com/' . self::REPO . '/releases',
			);
		}

		return false;
	}

	/**
	 * Whether this request is the "Check again" button on the Updates screen,
	 * which should bypass the cache. Limited to users who can update themes so
	 * nobody else can make page loads query the rate-limited API.
	 *
	 * @return bool
	 */
	private function is_forced_check() {
		global $pagenow;

		return is_admin()
			&& 'update-core.php' === $pagenow
			&& ! empty( $_GET['force-check'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			&& current_user_can( 'update_themes' );
	}
}
