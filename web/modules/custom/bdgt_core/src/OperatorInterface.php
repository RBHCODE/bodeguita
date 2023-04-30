<?php

namespace Drupal\bdgt_core;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining an operator entity type.
 */
interface OperatorInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
