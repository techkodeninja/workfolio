<?php
/**
 * Theme Mod Class.
 *
 * This class is a wrapper around the theme mod system for quickly getting mods.
 * It also provides helper methods for getting mods from specific features.
 *
 * @package   Workfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/workfolio
 */

namespace Workfolio\Tools;

use Closure;
use Backdrop\App;

use function Backdrop\Theme\mod;

/**
 * Theme mod class.
 *
 * @since  0.0.1
 * @access public
 */
class Mod {

	/**
	 * Returns a theme mod value.
	 *
	 * @since  0.0.1
	 * @access public
	 * @param  string  $name
	 * @param  mixed   $default
	 * @return mixed
	 */
	public static function get( $name, $default = '' ) {

		$fallback = static::fallback( $name );

		return mod( $name, ! $default && ! is_null( $fallback ) ? $fallback : $default );
	}

	/**
	 * Returns a default theme mod.
	 *
	 * @since  0.0.1
	 * @access public
	 * @param  string  $name
	 * @return mixed
	 */
	public static function fallback( $name ) {

		$mods = App::resolve( 'workfolio/mods' );

		if ( isset( $mods[ $name ] ) ) {

			return $mods[ $name ] instanceof Closure ? $mods[ $name ]->__invoke() : $mods[ $name ];
		}

		return null;
	}
}
