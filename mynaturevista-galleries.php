<?php
/**
 * Plugin Name:       myNaturevista Galleries – Photo Gallery, Slider & Before After
 * Plugin URI:        https://mynaturevista.com/integrations/wordpress
 * Description:       A photo gallery with lightbox, an image slider, a portfolio grid and a before and after comparison slider.
 * Version:           1.0.1
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            myNaturevista
 * Author URI:        https://mynaturevista.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       mynaturevista-galleries
 *
 * @package MyNaturevista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// myNaturevista is published as several plugins, one per family of widgets,
// that share the same core: the first one loaded defines it (each class is
// guarded), and every one registers its own family below.
require_once __DIR__ . '/includes/class-mynaturevista-api.php';
require_once __DIR__ . '/includes/class-mynaturevista-plugin.php';
require_once __DIR__ . '/includes/class-mynaturevista-admin.php';

MyNaturevista_Plugin::register_listing(
	array(
		'slug'    => 'mynaturevista-galleries',
		'file'    => __FILE__,
		'version' => '1.0.1',
		'first'   => 'before-after-slider',
		'widgets' => array(
			'photo-gallery' => 'Photo Gallery',
			'slider' => 'Slider',
			'portfolio' => 'Portfolio',
			'before-after-slider' => 'Before and After Slider',
		),
	)
);
