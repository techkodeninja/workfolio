<?php
/**
 * Theme filters and actions.
 *
 * Adds and defines custom filters and actions the theme adds to core ClassicPress.
 *
 * @package   Workfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/workfolio
 */

namespace Workfolio;

use Workfolio\Template\ErrorPage;

/**
 * Filters the excerpt more link, for excerpts that ClassicPress trims itself.
 *
 * @since  0.0.1
 * @access public
 * @return string
 */
add_filter( 'excerpt_more', function() {

	return '&thinsp;&hellip;&thinsp;' . excerpt_more_link();
} );

/**
 * Adds the "Continue reading" link to excerpts written by hand.
 *
 * ClassicPress only runs `excerpt_more` on excerpts it trims itself, so a hand-written
 * excerpt would end wherever its author stopped, with no link to the full post.
 *
 * @since  0.0.1
 * @access public
 * @param  string   $excerpt The excerpt.
 * @param  \WP_Post $post    The post.
 * @return string
 */
add_filter( 'get_the_excerpt', function( $excerpt, $post = null ) {

	if ( is_admin() || is_feed() || ! $post || ! has_excerpt( $post ) || false !== strpos( $excerpt, 'entry__more-link' ) ) {
		return $excerpt;
	}

	return $excerpt . ' ' . excerpt_more_link( $post );
}, 20, 2 );

/**
 * Adds error data for the 404 content template. Passes in the `ErrorPage` object
 * as the `$error` variable.
 *
 * @since  0.0.1
 * @access public
 * @param  Backdrop\Tools\Collection  $data
 * @return Backdrop\Tools\Collection
 */
add_filter( 'backdrop/view/content/data', function( $data ) {

	if ( is_404() ) {
		$data->add( 'error', new ErrorPage() );
	}

	return $data;

} );

/**
 * Shows the portfolio archive full width, like luthemes.com/portfolio:
 * no sidebar, so the theme grid gets the whole container.
 *
 * @since  0.0.1
 * @access public
 * @param  string $layout The layout.
 * @return string
 */
add_filter( 'workfolio/layout', function( $layout ) {

	if ( is_post_type_archive( 'backdrop-portfolio' ) ) {
		return 'no-sidebar';
	}

	return $layout;
} );

/**
 * Shows nine portfolio items per archive page, like luthemes.com.
 *
 * @since  0.0.1
 * @access public
 * @param  \WP_Query $query The query.
 * @return void
 */
add_action( 'pre_get_posts', function( $query ) {

	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'backdrop-portfolio' ) ) {
		return;
	}

	$query->set( 'posts_per_page', 9 );
} );

/**
 * Calls the portfolio archive "Themes", like luthemes.com.
 *
 * This is the filter the document title runs through (get_the_archive_title
 * calls it too), so the browser tab reads "Themes" instead of "Portfolios".
 *
 * @since  0.0.1
 * @access public
 * @param  string $title     The archive title.
 * @param  string $post_type The post type.
 * @return string
 */
add_filter( 'post_type_archive_title', function( $title, $post_type ) {

	if ( 'backdrop-portfolio' === $post_type ) {
		return esc_html__( 'Themes', 'workfolio' );
	}

	return $title;
}, 10, 2 );

/**
 * Shows social menu links as icons, with the title kept for screen readers.
 *
 * Looks in `public/svg/social-icons/` for an icon named after the link's site
 * (github.com -> github), then after its title. A link with no matching icon keeps its
 * title as text.
 *
 * @since  0.0.1
 * @access public
 * @param  array    $items The menu items.
 * @param  stdClass $args  The menu arguments.
 * @return array
 */
add_filter( 'wp_nav_menu_objects', function( $items, $args ) {

	if ( 'social' !== $args->theme_location ) {
		return $items;
	}

	foreach ( $items as $item ) {

		$host  = preg_replace( '/^www\./', '', (string) wp_parse_url( $item->url, PHP_URL_HOST ) );
		$names = array_filter( [ strtok( $host, '.' ), sanitize_title( $item->title ) ] );

		foreach ( $names as $name ) {
			$icon = get_parent_theme_file_path( "public/svg/social-icons/{$name}.svg" );

			if ( file_exists( $icon ) ) {
				$item->title = file_get_contents( $icon ) . '<span class="screen-reader-text">' . esc_html( $item->title ) . '</span>'; // phpcs:ignore
				break;
			}
		}
	}

	return $items;
}, 10, 2 );
