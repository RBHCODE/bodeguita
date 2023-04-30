<?php

namespace Drupal\bdgt_dock;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining a dock entity type.
 */
interface DockInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
