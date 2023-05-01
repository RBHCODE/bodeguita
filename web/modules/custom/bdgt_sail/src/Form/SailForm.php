<?php

namespace Drupal\bdgt_sail\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;

/**
 * Form controller for the sail entity edit forms.
 */
class SailForm extends ContentEntityForm {

  /**
   * {@inheritdoc}
   */
  public function save(array $form, FormStateInterface $form_state) {
    $result = parent::save($form, $form_state);

    $entity = $this->getEntity();

    $message_arguments = ['%label' => $entity->toLink()->toString()];
    $logger_arguments = [
      '%label' => $entity->label(),
      'link' => $entity->toLink($this->t('View'))->toString(),
    ];

    switch ($result) {
      case SAVED_NEW:
        $this->messenger()->addStatus($this->t('New sail %label has been created.', $message_arguments));
        $this->logger('bdgt_sail')->notice('Created new sail %label', $logger_arguments);
        break;

      case SAVED_UPDATED:
        $this->messenger()->addStatus($this->t('The sail %label has been updated.', $message_arguments));
        $this->logger('bdgt_sail')->notice('Updated sail %label.', $logger_arguments);
        break;
    }

    $form_state->setRedirect('entity.sail.canonical', ['sail' => $entity->id()]);

    return $result;
  }

}
