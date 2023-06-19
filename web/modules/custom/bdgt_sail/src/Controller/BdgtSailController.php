<?php

namespace Drupal\bdgt_sail\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Returns responses for BDGT Sail routes.
 */
class BdgtSailController extends ControllerBase {

  /**
   * Builds the response.
   */
  public function build() {
   
    $build['content'] = [
      '#type' => 'item',
      '#markup' => $this->t('It works!'),
    ];

    return $build;
  }

}
