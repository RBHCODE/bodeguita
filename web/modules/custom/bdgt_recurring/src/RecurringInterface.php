<?php

namespace Drupal\bdgt_recurring;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining a recurring entity type.
 */
interface RecurringInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
