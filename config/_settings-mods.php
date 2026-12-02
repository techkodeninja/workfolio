<?php
/**
 * Theme mods settings Config.
 *
 * Defines the default theme mods for the theme. Child themes can overwrite this
 * with a `config/settings-mod.php` file for changing the defaults.
 *
 * Configs are loaded early in the load process. If a default value requires PHP
 * code to execute, use a closure. It will be invoked at an appropriate time when
 * all functions/variables are set up and available for use.
 *
 * @package   Workfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link      https://luthemes.com/portfolio/workfolio
 */

use function Backdrop\Theme\is_classicpress;

return [

	# ------------------------a----------------------------------------------
	# Theme: Global
	# ----------------------------------------------------------------------
	#
	# Handles the global theme mods.

	# ----------------------------------------------------------------------
	# Theme: Header
	# ----------------------------------------------------------------------
	#
	# Handles the header theme mods.

	# ----------------------------------------------------------------------
	# Theme: Content
	# ----------------------------------------------------------------------
	#
	# Handles the content theme mods.
	'theme_content_layout' => 'left-sidebar',

	'featured_image_size' => 'workfolio-landscape-medium',

	# ----------------------------------------------------------------------
	# Theme: Footer
	# ----------------------------------------------------------------------
	#
	# Handles the footer theme mods.
	'theme_footer_powered_by' => false,

	'theme_footer_custom_credit' => function() {
		$year = gmdate( 'Y' ); // Get the current year

		// Every footer link gets the same BEM class, `.app-footer__link`.
		$link = [ 'class' => 'app-footer__link' ];

		$copyright = sprintf( __( "&#169; %1\$s. %2\$s.", 'workfolio' ), $year, Backdrop\Theme\Site\render_home_link( $link ) );

		if ( is_classicpress() ) {
			$footer_text = sprintf( __( "Powered by %1\$s and %2\$s.", 'workfolio' ), Backdrop\Theme\Site\render_cp_link( $link ), Backdrop\Theme\Site\render_theme_link( $link ) );
		} else {
			$footer_text = sprintf( __( "Powered by %1\$s and %2\$s.", 'workfolio' ), Backdrop\Theme\Site\render_wp_link( $link ), Backdrop\Theme\Site\render_theme_link( $link ) );
		}

		return $copyright . ' <br /> ' . $footer_text;
	},

];
