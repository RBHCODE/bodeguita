<?php

namespace Drupal\bdgt_core;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining an island entity type.
 */
interface IslandInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
