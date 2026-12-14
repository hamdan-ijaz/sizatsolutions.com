# SIZAT Solution

A WordPress site for SIZAT Solution, a healthcare coordination company, built with a custom ACF-driven theme on top of [Elementor](https://elementor.com/) (via the Hello Elementor base theme), running locally via XAMPP.

## Stack

- WordPress core (`wp-admin/`, `wp-includes/`, root `wp-*.php` files)
- Active theme: `wp-content/themes/sizat` — custom ACF-driven theme for the SIZAT Solution site
- `hello-elementor` — minimalist base theme used alongside Elementor page building
- Default WordPress themes (`twentytwentyfour`, `twentytwentythree`, `twentytwentytwo`) kept as WordPress's required fallback themes
- Plugins:
  - `advanced-custom-fields-pro` — custom fields used by the theme
  - `duplicator` — site backup/migration (backup archives themselves are excluded, see below)
  - `wpforms-lite` — contact/intake forms
  - `wp-mail-smtp` — reliable outgoing email delivery
  - `limit-login-attempts-reloaded` — brute-force login protection
  - `classic-editor` — classic post editor

## Local setup (XAMPP)

1. Place this folder in `xampp/htdocs/` (already matches `sizat`).
2. Create a MySQL database named `sizat_local` (via phpMyAdmin or the MySQL CLI).
3. Copy `wp-config-sample.php` to `wp-config.php` and fill in your local DB settings (DB name `sizat_local`, your MySQL user/password) and a fresh set of secret keys/salts from the [WordPress secret-key generator](https://api.wordpress.org/secret-key/1.1/salt/).
4. Start Apache + MySQL in XAMPP and visit `http://localhost/sizat/` to run the WordPress install, or import an existing database export if you have one.
5. Activate the `SIZAT Solution` theme and the plugins listed above under **Plugins** in `wp-admin`.

## Notes

- `wp-config.php`, `wp-content/debug.log`, and `wp-content/backups-dup-lite/` are intentionally excluded from this repo (see `.gitignore`) — they hold environment-specific DB credentials/secrets and full Duplicator site+database backup archives, not source code.
- `wp-cli.phar` (the WP-CLI binary) is also excluded — it's a third-party tool, not part of the site.
- `advanced-custom-fields-pro` is a licensed/paid plugin bundled here for local development; keep that in mind regarding redistribution if this repository is public.
