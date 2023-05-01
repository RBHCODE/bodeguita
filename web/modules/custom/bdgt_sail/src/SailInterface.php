<?php

namespace Drupal\bdgt_sail;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining a sail entity type.
 */
interface SailInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
