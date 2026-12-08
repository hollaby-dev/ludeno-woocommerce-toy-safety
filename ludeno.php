<?php
/**
 * Plugin Name: Ludeno: EU Toy Safety Warnings for WooCommerce
 * Plugin URI: https://hollaby.com/ludeno/
 * Description: Shows the official EU toy safety warnings (Toy Safety Directive, Annex V) on the product page of each toy, before the add to cart button, in the languages of the delivery country.
 * Version: 0.1.0
 * Requires at least: 7.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 11.2
 * WC tested up to: 11.3
 * Author: Hollaby
 * Author URI: https://hollaby.com/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ludeno
 * Domain Path: /core/languages
 *
 * Source file of the plugin: tools/woo-build.ts renames the namespace of the shared core
 * (Cfb\Jouets) for this plugin, embeds the core, its loader and the rule bundle, and
 * zips the result (docs/03-woocommerce.md 3.9).
 *
 * @package Cfb\Jouets
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/core/autoload.php';

\Cfb\Jouets\Plugin::boot(
	array(
		'file'       => __FILE__,
		'obligation' => 'jouets-avertissements',
		'prefix'     => 'cfb_toys',
		'name'       => 'Ludeno',
		'toys'       => true,
		'site'       => 'https://hollaby.com/ludeno/',
		'help'       => array(
			'en' => 'https://hollaby.com/ludeno/en/help/',
			'de' => 'https://hollaby.com/ludeno/de/help/',
		),
		'bundle'     => __DIR__ . '/rules/rules.bundle.json',
	)
);
