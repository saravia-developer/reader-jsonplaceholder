<?php
/*
 * Plugin Name: Reader Jsonplaceholder
 * Description: Plugin created to get phrases of JSONPLACEHOLDER API.
 * Version: 1.0.0
 * Author: Luis Saravia.
 * Requires PHP: 8.0
 */

defined('ABSPATH') || exit;

define('RJSONP_BASE_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('RJSONP_PUBLIC_PATH', RJSONP_BASE_PLUGIN_PATH . 'public/');
define('RJSONP_INCLUDES_PATH', RJSONP_BASE_PLUGIN_PATH . 'includes/');


define('RJSONP_BASE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('RJSONP_PUBLIC_URL', RJSONP_BASE_PLUGIN_URL . 'public/');
define('RJSONP_INCLUDES_URL', RJSONP_BASE_PLUGIN_URL . 'includes/');


define('RJSONP_REST_API', 'https://jsonplaceholder.typicode.com/posts');

require_once RJSONP_INCLUDES_PATH . 'activation.php';
require_once RJSONP_INCLUDES_PATH . 'deactivation.php';
require_once RJSONP_PUBLIC_PATH . 'class-public.php';

use RJSONP\Includes\Activation;
use RJSONP\Includes\Deactivation;
use RJSONP\Pub\Class_Public;

function RJSONP_Activation()
{
	Activation::init();
}
register_activation_hook(__FILE__, 'RJSONP_Activation');

function RJSONP_Deactivation()
{
	Deactivation::init();
}
register_deactivation_hook(__FILE__, 'RJSONP_Deactivation');


$class_pub = new Class_Public();
$class_pub->init();