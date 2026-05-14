<?php
namespace RJSONP\Pub;

use Exception;

require_once RJSONP_PUBLIC_PATH . 'services/rjsonp_services.php';

class RJSONP_Controller
{

  public static function get_data()
  {
    try {
      $controller = new RJSONP_Services();
      $data = $controller->get_data();
      return $data;
    } catch (Exception $e) {
      error_log($e->getMessage());
      return [];
    }
  }

}