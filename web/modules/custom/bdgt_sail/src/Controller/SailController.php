<?php

namespace Drupal\bdgt_sail\Controller;

use Drupal\Core\Controller\ControllerBase;

class SailController extends ControllerBase {

  public function content() {
    return [
      '#theme' => 'sail-calendar',
      '#variables' => [],
    ];
  }

}
