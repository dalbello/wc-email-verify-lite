=== WooCommerce Email Verification Lite ===
Contributors: tinyship
Tags: woocommerce, email verification, customer accounts, registration
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight, truly free email verification plugin for WooCommerce accounts.

== Description ==

WooCommerce does not verify customer emails by default.
This plugin adds simple verification without third-party APIs, paid plans, or upsells.

Features:
* Sends a verification link after account registration
* Blocks login until email is verified
* Uses native WordPress email delivery (`wp_mail`)
* No external API dependencies
* No tracking, no premium nags, no bloat

== Installation ==

1. Upload the plugin ZIP via **Plugins > Add New > Upload Plugin**
2. Activate **WooCommerce Email Verification Lite**
3. Done — verification is automatic for new accounts

== Frequently Asked Questions ==

= Does this require WooCommerce? =

Yes. The plugin only boots when WooCommerce is active.

= Does it use external email validation APIs? =

No. It only verifies ownership via email link click.

= Is there a paid version? =

No. This plugin is free.

== Changelog ==

= 1.0.0 =
* Initial release
