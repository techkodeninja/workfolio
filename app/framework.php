<?php
/**
 * Bootstrap the Workfolio Theme.
 *
 * This file initializes the Workfolio theme by creating a new instance of the
 * Backdrop Core Application, registering service providers, and bootstrapping
 * the application. This is the core entry point for setting up the theme's
 * architecture and extending its capabilities.
 *
 * @package   Workfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/workfolio
 */

# ----------------------------------------------------------------------------------
# Create a new application.
# ----------------------------------------------------------------------------------
#
# This code creates the one true instance of the Backdrop Core Application, which can
# be access via the `Backdrop\app();` function or the `Backdrop\App` static class after
# the application has been booted.

$theme = function_exists( 'Backdrop\booted' ) && Backdrop\booted() ? Backdrop\app() : new Backdrop\Core\Application();

# ------------------------------------------------------------------------------
# Register default service providers with the application.
# ------------------------------------------------------------------------------
#
# Here are the default service providers that are essential for the theme to function
# before booting the application. These service providers form the foundation for the
# theme. Backdrop 2.0 only has the application and the container, so each feature the
# theme uses is its own package with its own provider. The customizer's provider isn't
# here: `Workfolio\Customize\Provider` boots the customizer with the theme's components,
# and booting the package's provider too would boot it twice.
$theme->provider( Backdrop\Attr\Provider::class );
$theme->provider( Backdrop\Template\Hierarchy\Provider::class );
$theme->provider( Backdrop\Template\Manager\Provider::class );
$theme->provider( Backdrop\View\Provider::class );
$theme->provider( Backdrop\Pagination\Provider::class );
$theme->provider( Backdrop\Languages\Provider::class );
$theme->provider( Backdrop\Theme\Provider::class );
$theme->provider( Backdrop\Fonts\Provider::class );
// Chassis: the page skeleton (header, menu, content and sidebar, footer), components and
// the menu script, styled by `chassis.json`. It loads before the theme's own stylesheet.
$theme->provider( Techkodeninja\Chassis\Providers\Backdrop::class );

# ------------------------------------------------------------------------------
# Register additional service providers for the theme.
# ------------------------------------------------------------------------------
#
# These are the additional service providers that are crucial for the theme to
# operate before booting the application. These providers offer supplementary
# features to the theme.
$theme->provider( Workfolio\Provider::class );
$theme->provider( Workfolio\CleanCP\Provider::class );
$theme->provider( Workfolio\CustomHeader\Provider::class );
$theme->provider( Workfolio\Customize\Provider::class );
$theme->provider( Workfolio\Image\Provider::class );
$theme->provider( Workfolio\Layout\Provider::class );
$theme->provider( Workfolio\Menu\Provider::class );
$theme->provider( Workfolio\Settings\Provider::class );
$theme->provider( Workfolio\Sidebar\Provider::class );
$theme->provider( Workfolio\Vite\Provider::class );

# ------------------------------------------------------------------------------
# Perform bootstrap actions.
# ------------------------------------------------------------------------------
#
# This code creates an action hook that child themes or plugins can utilize to
# integrate their own binding into the bootstrap process before the app is booted.
# The action callback receives the application instance as a parameter.

do_action( 'workfolio/bootstrap', $theme );

# ------------------------------------------------------------------------------
# Bootstrap the application.
# ------------------------------------------------------------------------------
#
# The code invokes the `boot();` method of the application, which initiates the
# launch of the application. Congratulations on a job well done!

$theme->boot();
