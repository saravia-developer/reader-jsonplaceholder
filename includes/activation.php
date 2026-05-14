<?php
namespace RJSONP\Includes;

require_once RJSONP_PUBLIC_PATH . 'load_pages.php';

use RJSONP\Frontend\Load_Pages;

class Activation
{
  public static function init()
  {
    $rjsonp_pages = new Load_Pages();
    $rjsonp_pages->init();
  }
}