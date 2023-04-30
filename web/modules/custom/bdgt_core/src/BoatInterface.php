<?php

namespace Drupal\bdgt_core;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining a boat entity type.
 */
interface BoatInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
