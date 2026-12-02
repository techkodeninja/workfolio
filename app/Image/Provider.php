<?php
/**
 * Image Service Provider.
 *
 * Bootstraps the image component.
 *
 * @package   Workfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/workfolio
 */

namespace Workfolio\Image;

use Backdrop\Core\ServiceProvider;

/**
 * Image service provider class.
 *
 * @since  0.0.1
 * @access public
 */
class Provider extends ServiceProvider {

	/**
	 * Binds image component to the container.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function register(): void {

		$this->app->singleton( Size\Sizes::class   );

		$this->app->singleton( Size\Component::class, function() {
			return new Size\Component(
				$this->app->resolve( Size\Sizes::class )
			);
		} );

		$this->app->alias( Size\Sizes::class,     'image/sizes'   );

	}

	/**
	 * Bootstrap the image size component.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function boot(): void {
		$this->app->resolve( Size\Component::class   )->boot();
	}
}
