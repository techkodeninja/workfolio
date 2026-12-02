<?php
/**
 * Vite assets provider
 *
 * Binds the parent theme's Vite manifest, which `Workfolio\Vite\asset()` reads.
 *
 * @package   Workfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/workfolio
 */

namespace Workfolio\Vite;

use Backdrop\Core\ServiceProvider;

/**
 * Vite service provider.
 *
 * @since  0.0.1
 * @access public
 */
class Provider extends ServiceProvider {

	/**
	 * Callback executed when the `Backdrop\Core\Application` class registers
	 * providers. Use this method to bind items to the container.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
    public function register(): void {

        // Bind the Vite manifest, which maps source paths to the hashed build files.
        $this->app->singleton( 'workfolio/vite/parent', function() {

            $file = get_template_directory() . '/' . 'public/assets/manifest.json';

            return file_exists( $file ) ? json_decode( file_get_contents( $file ), true ) : null;
        } );
    }
}