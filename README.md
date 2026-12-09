# Kill Random Route

Turns off the WordPress 7.2 `/random/` redirect. Core shipped a slot machine. This site did not ask for one.

Request `/random/` and WordPress 7.2 runs the main query with `ORDER BY RAND()`, grabs one published post, and sends the visitor there. The same thing happens for categories, tags, authors, and any post type that registered itself as randomable. The [dev note](https://make.wordpress.org/core/2026/11/05/your-content-is-going-to-get-more-random/) says turn it off if you have a legitimate reason, or if you simply hate fun.

This is the hate-fun build.

A random redirect is a toy a site used to install on purpose. Matt Mullenweg shoving it into core makes that kind of plugin unnecessary, and WordPress is worse for it. Every install inherits the slot machine, then needs a file like this to put it back in the box. Shipping the off switch next to the feature is the concession. The feature still ships on.

## Install

Drop `kill-random-route.php` in `wp-content/mu-plugins/`. It is a must-use plugin on purpose: a theme swap will not bring the route back, and it does not show up as something you can casually deactivate.

The filter is `wp_enable_random_content_redirect`. Returning false means no random rewrite rules are generated, the Random base field stays off Settings → Permalinks, and the query var is ignored. On 7.1 and older nothing is listening, so the file sits there until the site updates.

Compiled rewrite rules live in the database. After the file lands, save Permalinks or run:

```bash
wp rewrite flush
```

`/random/` should then 404.

## Requirements

- WordPress 6.0 or newer (the route arrives in 7.2)
- PHP 7.4 or newer

## License

GPL-2.0-or-later
