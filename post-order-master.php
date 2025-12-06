<?php
/**
 * Plugin Name: Post Order Master - Free Drag & Drop Hierarchy Manager
 * Plugin URI: https://yalogica.com/post-order-master
 * Description: Organize WordPress posts, pages, and custom post types into nested hierarchies with drag & drop simplicity
 * Version: 1.2.0
 * Requires at least: 5.0
 * Requires PHP: 8.2
 * Author: Yalogica
 * Author URI: https://yalogica.com
 * License: GPLv3
 * Text Domain: post-order-master
 * Domain Path: /languages
 */
namespace Yalogica\PostOrderMaster;

defined( 'ABSPATH' ) || exit;

define( 'POST_ORDER_MASTER_PLUGIN_NAME', 'post-order-master' );
define( 'POST_ORDER_MASTER_PLUGIN_VERSION', '1.2.0' );
define( 'POST_ORDER_MASTER_PLUGIN_BASE_NAME', plugin_basename( __FILE__ ) );
define( 'POST_ORDER_MASTER_PLUGIN_PATH', __DIR__ );
define( 'POST_ORDER_MASTER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'POST_ORDER_MASTER_PLUGIN_REST_URL', 'post-order-master/v1' );
define( 'POST_ORDER_MASTER_PLUGIN_PUBLIC_REST_URL', 'post-order-master/public/v1' );
define( 'POST_ORDER_MASTER_DOCS_URL', 'https://yalogica.com/docs/post-order-master/' );

require_once( __DIR__ . '/includes/autoload.php' );

(new Plugin())->run();
