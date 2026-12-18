# CINQ Disable Comments

WordPress plugin that turns comments and pings off on every post type, hides existing comments, and removes the Comments menu, toolbar item and feed link. No settings screen.

**Repository:** [`agencecinq/cinq-wp-disable-comments`](https://github.com/agencecinq/cinq-wp-disable-comments)

## Requirements

- WordPress 6.0+
- PHP 8.1+

## Lint (WordPress Coding Standards)

```bash
composer install
composer lint          # phpcs
composer lint:fix     # phpcbf (auto-fix)
```

Use `./vendor/bin/phpcs`, not the global `phpcs` binary — the global install does not register the WordPress standards.

## Install

Copy the plugin file into `mu-plugins`. WordPress loads it on every request. It is listed under **Plugins → Must-Use**, not with the regular plugins.

```bash
cp cinq-wp-disable-comments.php /path/to/wp-content/mu-plugins/
```

Replace that file when the plugin changes.

To install it as a regular plugin, copy the folder to `wp-content/plugins/cinq-wp-disable-comments` and activate **CINQ Disable Comments** in the WordPress admin. It then appears in the plugin list and stays off until activated.

## What it does

- `comments_open` and `pings_open` return `false` on every post, existing ones included: `wp-comments-post.php` answers 403 and XML-RPC pingbacks are refused.
- `comments` and `trackbacks` supports are removed from every post type that declares them, late on `init` so post types registered by the theme and other plugins are covered. The Discussion box leaves the edit screen.
- Comments already stored stay in the database, but the theme gets an empty list (`comments_array`) and a count of 0 (`get_comments_number`).
- The comments feed link leaves the `<head>` (`feed_links_show_comments_feed`).
- The **Comments** admin menu and the toolbar item are removed.

## Scope

- No options, no admin UI, no front-end assets
- Stored comments are neither deleted nor moderated: delete them from the database if needed
- **Settings → Discussion** stays available, its settings no longer have any effect

## License

MIT © [CINQ](https://agencecinq.com)
