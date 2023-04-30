<?php

namespace Drupal\bdgt_dock;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining a Section entity type.
 */
interface SectionInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
