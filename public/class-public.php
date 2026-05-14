<?php
namespace RJSONP\Pub;

use RJSONP\Pub\RJSONP_Controller;
require_once RJSONP_PUBLIC_PATH . 'controllers/rjsonp_controller.php';

class Class_Public
{

  public function init()
  {
    add_action('wp_enqueue_scripts', function() {
      $this->load_scripts();
      $this->load_styles();
    });
  }

  public function load_scripts()
  {
    if(!is_page(['page-jsonplaceholder'])) {
      return;
    }

    $name = 'pagination';
    $stylesheet_url = RJSONP_PUBLIC_URL . 'js/pagination.js';
    $stylesheet_path = RJSONP_PUBLIC_PATH . 'js/pagination.js';
    $deps = [];
    $version = file_exists($stylesheet_path) ? filectime($stylesheet_path) : time();
    $args = [];

    wp_enqueue_script(
      $name,
      $stylesheet_url,
      $deps,
      $version,
      array_merge($args, ['in_footer' => true])
    );

    wp_localize_script(
      $name,
      'rjsonp_data',
      [
        'data' => RJSONP_Controller::get_data()
      ]
    );
  }

  public function load_styles()
  {
    $name = 'jsonplaceholder-style';
    $stylesheet_url = RJSONP_BASE_PLUGIN_URL . 'style.css';
    $stylesheet_path = RJSONP_BASE_PLUGIN_PATH . 'style.css';
    $deps = [];
    $version = file_exists($stylesheet_path) ? filectime($stylesheet_path) : time();

    wp_enqueue_style(
      $name,
      $stylesheet_url,
      $deps,
      $version,
      'all'
    );
  }

}