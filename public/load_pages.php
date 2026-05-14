<?php
namespace RJSONP\Frontend;

use RJSONP\Includes\Utils;

require_once RJSONP_INCLUDES_PATH . 'utils.php';


class Load_Pages
{
  public $pages_ids;

  public function init()
  {
    $this->pages_ids = [];

    $this->page_jsonplaceholder();

    update_option('bkh_created_pages', array_filter($this->pages_ids));
  }

  private function page_jsonplaceholder()
  {
    $slug_page = 'page-jsonplaceholder';
    $page_init = 'reader-jsonplaceholder-template.php';

    $this->pages_ids[] = Utils::create_page(
      $slug_page,
      $page_init,
      [
        'post_title' => 'Page phrase',
        'post_content' => $page_init,
        'post_status' => 'publish',
        'post_author' => 1,
        'post_type' => 'page',
        'post_name' => $slug_page
      ]
    );
  }

  public function delete_all_page_jsonplaceholder()
  {
    $pages_ids = get_option('bkh_created_pages', []);

    if (is_array($pages_ids)) {
      foreach ($pages_ids as $page_id) {
        wp_delete_post((int) $page_id, true);
      }
    }

    delete_option('bkh_created_pages');
  }
}