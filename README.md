# dw-theme

A simple one-page block theme for DigiWatts, built to showcase WordPress plugins, React apps and other projects.

## Structure

- `theme.json`: palette (dark base, "volt" yellow accent), type scale, spacing and element styles
- `templates/front-page.html`: the one-pager, built from the four section patterns below
- `patterns/hero.php`, `projects.php`, `about.php`, `contact.php`: the sections. Each has an anchor (`#work`, `#about`, `#contact`) that the header nav links to
- `templates/page.html`, `single.html`, `index.html`, `404.html`: fallbacks for any other URLs
- `parts/header.html`, `parts/footer.html`: sticky header and footer
- `style.css`: theme header plus a small amount of CSS (sticky header blur, hero glow, card hover)

## Adding a project

Add an entry to the `$dw_groups` array at the top of `patterns/projects.php` (tag, name, description, optional URL).
Note: once the front page is edited in the Site Editor, WordPress saves a copy to the database and the file is no longer used. Reset the template there to pick up file changes again.

## Releases

Releases are automated with [release-please](https://github.com/googleapis/release-please), following the same process as the DigiWatts plugins (`.github/workflows/release.yml`):

1. Merge a PR into `main` that contains [Conventional Commits](https://www.conventionalcommits.org/).
2. release-please opens a release PR that bumps the version in `.release-please-manifest.json`, `CHANGELOG.md` and the `Version:` header in `style.css`. The workflow merges that PR straight away.
3. A GitHub release and tag (e.g. `1.0.1`) are created, and `bin/build.sh` attaches `dw-theme.zip` to the release.

Only some commit types cut a release:

| Commit type | Version bump |
| --- | --- |
| `fix:`, `perf:` | patch (1.0.0 → 1.0.1) |
| `feat:` | minor (1.0.0 → 1.1.0) |
| `feat!:` / `BREAKING CHANGE:` footer | major (1.0.0 → 2.0.0) |
| `chore:`, `docs:`, `ci:`, `style:`, `refactor:`, `test:` | no release |

To build the zip locally: `./bin/build.sh`.

## Updates in WordPress

`inc/class-dw-theme-updater.php` offers each new GitHub release under Dashboard → Updates and Appearance → Themes, so the theme updates like any other (auto-updates included). The `Update URI` header in `style.css` keeps wordpress.org from answering for this slug.

The repo is public, so no token or configuration is needed. Releases are cached for 12 hours; **Check again** on the Updates screen skips the cache.
