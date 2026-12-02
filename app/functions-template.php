<?php
/**
 * Template tags.
 *
 * This file holds template tags for the theme. Template tags are PHP functions
 * meant for use within theme templates.
 *
 * @package   Workfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/workfolio
 */

namespace Workfolio;

/**
 * Returns the metadata separator.
 *
 * @since  0.0.1
 * @access public
 * @param  string  $sep  String to separate metadata.
 * @return string
 */
function sep( $sep = '' ) {

	return apply_filters(
		'workfolio/sep',
		sprintf(
			' <span class="entry__sep">%s</span> ',
			$sep ?: esc_html_x( '&middot;', 'meta separator', 'workfolio' )
		)
	);
}

/**
 * Returns the "Continue reading" link for an excerpt. Its class is Chassis's
 * `.entry__more-link`, so Chassis styles it.
 *
 * @since  0.0.1
 * @access public
 * @param  int|\WP_Post|null $post The post. Defaults to the current post.
 * @return string
 */
function excerpt_more_link( $post = null ) {

	return sprintf(
		'<a href="%s" class="entry__more-link">%s</a>',
		esc_url( get_permalink( $post ) ),
		sprintf(
			// Translators: %s is the post title for screen readers.
			esc_html__( 'Continue reading&nbsp;%s&nbsp;&rarr;', 'workfolio' ),
			'<span class="screen-reader-text">' . esc_html( get_the_title( $post ) ) . '</span>'
		)
	);
}

/**
 * Returns the global layout from Customize -> Theme: Content -> Layout:
 * `left-sidebar`, `right-sidebar` or `no-sidebar`.
 *
 * @since  0.0.1
 * @access public
 * @return string
 */
function layout() {

	$layout = Tools\Mod::get( 'theme_content_layout' );

	return apply_filters(
		'workfolio/layout',
		in_array( $layout, [ 'left-sidebar', 'right-sidebar', 'no-sidebar' ], true ) ? $layout : Tools\Mod::fallback( 'theme_content_layout' )
	);
}

/**
 * Whether the content shows the primary sidebar: not with the No Sidebar layout, or when the
 * sidebar has no widgets.
 *
 * @since  0.0.1
 * @access public
 * @return bool
 */
function has_sidebar() {

	return 'no-sidebar' !== layout() && is_active_sidebar( 'primary' );
}

/**
 * Returns the classes for the content area: Chassis's `app-content` and `container`, with
 * `app-content--sidebar-left` or `--sidebar-right` when there is a sidebar.
 *
 * @since  0.0.1
 * @access public
 * @return string
 */
function content_class() {

	$classes = [ 'app-content', 'container' ];

	if ( has_sidebar() ) {
		$classes[] = 'left-sidebar' === layout() ? 'app-content--sidebar-left' : 'app-content--sidebar-right';
	}

	return implode( ' ', apply_filters( 'workfolio/content/class', $classes ) );
}

/**
 * Displays the primary sidebar next to the content when the layout has one.
 *
 * In the customizer preview it's also printed, hidden, with the No Sidebar layout, so the
 * Layout setting can show and hide it without reloading the preview.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
function display_sidebar() {

	$preview = is_customize_preview() && is_active_sidebar( 'primary' );

	if ( has_sidebar() || $preview ) {
		\Backdrop\View\display( 'sidebar', 'primary', [
			'location' => 'primary',
			'hidden'   => ! has_sidebar(),
		] );
	}
}

/**
 * Registers the Landing page template.
 *
 * The template file lives in the views folder; the template manager adds it
 * to the Template dropdown for pages. The hierarchy already uses a page's
 * assigned template first.
 *
 * @since  0.0.1
 * @access public
 * @param  \Backdrop\Template\Manager\Templates $templates  Templates collection.
 * @return void
 */
add_action( 'backdrop/templates/register', function( $templates ) {

	$templates->add( 'landing.php', [
		'label'      => __( 'Landing', 'workfolio' ),
		'post_types' => [ 'page' ],
	] );
} );
