<?php
namespace RJSONP\Includes;

class Utils
{
  public static function create_page($slug_page, $template_path, $options_page)
  {
    $path_directory_templates = RJSONP_PUBLIC_PATH . '/templates/';
    $page_exists = get_page_by_path($slug_page);
    $template_exists = file_exists($path_directory_templates . $template_path);
    $template = '';

    if (!$template_exists) {
      $template = '';
    } else {

      ob_start();
      require_once $path_directory_templates . $template_path;
      $template = ob_get_clean();
    }

    $options_page['post_content'] = $template;

    if (!$page_exists && $template_exists) {
      return wp_insert_post($options_page);
    }
  }
}