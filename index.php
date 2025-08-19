<?php
/**
 * Plugin Name: WP Books API Demo
 * Description: Demonstrates a Custom Post Type (Books), a REST API endpoint, a shortcode, and basic caching using transients.
 * Version: 1.0.0
 * Author: Your Name
 * License: MIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1) Register Custom Post Type: book
 * Uses show_in_rest so it works with Gutenberg + REST.
 * Docs: register_post_type(), show_in_rest. 
 */
function gb_register_book_cpt() {
	$args = array(
		'label'        => __( 'Books', 'gb' ),
		'public'       => true,
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		'menu_icon'    => 'dashicons-book',
	);
	register_post_type( 'book', $args );
}
add_action( 'init', 'gb_register_book_cpt' );

/**
 * 2) Shortcode: [book_list limit="5"]
 * Outputs a simple list of Books with fully escaped output.
 * Docs: add_shortcode(), escaping. 
 */
function gb_book_list_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'limit' => 5,
		),
		$atts,
		'book_list'
	);

	$query = new WP_Query(
		array(
			'post_type'      => 'book',
			'posts_per_page' => (int) $atts['limit'],
			'no_found_rows'  => true,
		)
	);

	ob_start();

	if ( $query->have_posts() ) {
		echo '<ul class="gb-book-list">';
		while ( $query->have_posts() ) {
			$query->the_post();

			$title = get_the_title();
			$link  = get_permalink();

			echo '<li><a href="' . esc_url( $link ) . '">' . esc_html( $title ) . '</a></li>';
		}
		echo '</ul>';
	} else {
		echo '<p>' . esc_html__( 'No books found.', 'gb' ) . '</p>';
	}

	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'book_list', 'gb_book_list_shortcode' );

/**
 * 3) REST API endpoint: GET /wp-json/demo/v1/books
 * Returns latest books. Cached for 5 minutes using transients.
 * Docs: register_rest_route(), Transients API. 
 */
function gb_register_books_endpoint() {
	register_rest_route(
		'demo/v1',
		'/books',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => function ( WP_REST_Request $request ) {
				$data = get_transient( 'gb_books_api' );

				if ( false === $data ) {
					$posts = get_posts(
						array(
							'post_type'   => 'book',
							'numberposts' => 5,
							'orderby'     => 'date',
							'order'       => 'DESC',
						)
					);

					$data = array_map(
						function ( $p ) {
							return array(
								'id'    => (int) $p->ID,
								'title' => get_the_title( $p ),
								'link'  => get_permalink( $p ),
							);
						},
						$posts
					);

					// Cache for 5 minutes for performance.
					set_transient( 'gb_books_api', $data, 5 * MINUTE_IN_SECONDS );
				}

				return rest_ensure_response( $data );
			},
		)
	);
}
add_action( 'rest_api_init', 'gb_register_books_endpoint' );
