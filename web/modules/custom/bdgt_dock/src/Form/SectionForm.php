<?php

namespace Drupal\bdgt_dock\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;

/**
 * Form controller for the Section entity edit forms.
 */
class sectionForm extends ContentEntityForm {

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
        $this->messenger()->addStatus($this->t('New Section %label has been created.', $message_arguments));
        $this->logger('bdgt_dock')->notice('Created new Section %label', $logger_arguments);
        break;

      case SAVED_UPDATED:
        $this->messenger()->addStatus($this->t('The Section %label has been updated.', $message_arguments));
        $this->logger('bdgt_dock')->notice('Updated Section %label.', $logger_arguments);
        break;
    }

    $form_state->setRedirect('entity.section.canonical', ['section' => $entity->id()]);

    return $result;
  }

}
