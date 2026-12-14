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
