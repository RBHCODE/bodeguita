<?php

namespace Drupal\bdgt_recurring\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;

/**
 * Form controller for the recurring entity edit forms.
 */
class RecurringForm extends ContentEntityForm {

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
        $this->messenger()->addStatus($this->t('New recurring %label has been created.', $message_arguments));
        $this->logger('bdgt_recurring')->notice('Created new recurring %label', $logger_arguments);
        break;

      case SAVED_UPDATED:
        $this->messenger()->addStatus($this->t('The recurring %label has been updated.', $message_arguments));
        $this->logger('bdgt_recurring')->notice('Updated recurring %label.', $logger_arguments);
        break;
    }

    $form_state->setRedirect('entity.recurring.canonical', ['recurring' => $entity->id()]);

    return $result;
  }

}
