# WP Books API Demo

A tiny WordPress plugin that demonstrates **Custom Post Types (Books)**, a **custom REST API endpoint**, an **escaped/secure shortcode**, and **performance caching (Transients)** — aligned with enterprise WordPress best practices.

## What it includes
- `register_post_type( 'book' )` with `show_in_rest` for Gutenberg + REST.  
- REST: `GET /wp-json/demo/v1/books` (cached 5 minutes with Transients).  
- Shortcode: `[book_list limit="5"]` — outputs escaped HTML links.  
- Written with WordPress security guidance (validate/sanitize/escape).

## How to try it
1. Zip this folder and upload via **WP Admin → Plugins → Add New → Upload**.
2. Activate **WP Books API Demo**.
3. Add a few **Books** (WordPress admin → Books → Add New).
4. Add a page with `[book_list]` to see a list.
5. Visit `/wp-json/demo/v1/books` to see JSON (e.g., in your browser).

## Coding standards (PHPCS/WPCS/VIPCS)
Code is designed to be clean under:
- **WPCS – WordPress Coding Standards**  
- **VIPCS – WordPress VIP Coding Standards**  
Run locally if you want:
```bash
phpcs --standard=WordPress index.php
phpcs --standard=WordPress-VIP-Go index.php
