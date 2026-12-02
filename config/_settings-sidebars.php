<?php
/**
 * Sidebar Settings Configuration.
 *
 * This file defines the sidebar locations for the Workfolio theme.
 * These settings are used during theme initialization to register
 * the available sidebars with their respective names and descriptions.
 *
 * @package   Workfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/workfolio
 */

return [
    'primary' => [
        'name'        => __( 'Primary Sidebar', 'workfolio' ),
        'description' => __( 'The main sidebar for widgets alongside primary content.', 'workfolio' )
    ],
    'footer' => [
        'name'        => __( 'Footer Sidebar', 'workfolio' ),
        'description' => __( 'A widget area displayed in the footer section of the site.', 'workfolio' )
    ],
];
