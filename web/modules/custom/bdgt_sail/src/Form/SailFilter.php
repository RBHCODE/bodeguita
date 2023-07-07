<?php

namespace Drupal\bdgt_sail\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Database\Database;
use Drupal\Core\Url;
use Drupal\Core\Routing;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\HtmlCommand;
use Drupal\Core\Ajax\InvokeCommand;
use Drupal\Core\Ajax\AlertCommand;
use Drupal\Core\Ajax\ReplaceCommand;
use Drupal\Core\Ajax\OpenModalDialogCommand;
use Drupal\Core\Form\FormState;
use Drupal\bdgt_sail\TimezoneService;
use Drupal\Core\Render\Markup;
/**
 * Provides the form for edit students.
 */
class SailFilter extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'sail_filter_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state,$record = NULL) {

//    $allowedValues = [];
//$entityType = 'sail';
//$fieldName = 'field_sail_status';
//$fields = \Drupal::service('entity_field.manager')->getFieldDefinitions($entityType, 'sail');
//if (array_key_exists($fieldName, $fields)) {
//  /** @var \Drupal\field\Entity\FieldConfig $fieldConfig */
//  $fieldConfig = $fields[$fieldName];
//  $allowedValues = $fieldConfig->getSetting('allowed_values');
//}
$sectioncontroller = \Drupal::entityTypeManager()->getStorage('section');
             $section = $sectioncontroller->load(1);
  $form['boat_id'] = [
		  '#type' => 'hidden',
		  '#attributes' => array(
             'class' => ['txt-class'],
           ),
		  '#default_value' => (isset($record['boat_id'])) ? $record['boat_id'] : '',
		];
   $form['operator_id'] = [
		  '#type' => 'hidden',
		  '#attributes' => array(
             'class' => ['txt-class'],
           ),
		  '#default_value' => (isset($record['operator_id'])) ? $record['operator_id'] : '',
		];
   
//    $form['section_id'] = [
//		  '#type' => 'hidden',
//		  '#attributes' => array(
//             'class' => ['txt-class'],
//           ),
//		  '#default_value' => 1,
//		];
   $form['topwrap'] = array(
  '#type' => 'container',
  '#attributes' => array('class' => array('container-topwrap')),
);    
     
   $form['topwrap']['basic'] = array(
  '#type' => 'container',
  '#attributes' => array('class' => array('container-inline' , 'option-box flex-1' , 'd-flex')),
);    

    $form['topwrap']['basic']['filter_operator'] = [
    '#type' => 'entity_autocomplete',
     '#required' => false,
    '#title_display' => 'invisible',
   
    '#ajax' => array(
          'callback' => array($this, 'filterSailData'),
          'event' => 'change',
        ),
    '#attributes' => [
        'class' => [
          'use-ajax',
        ],
    ],     
    '#placeholder' => 'Operator',
    '#target_type' => 'operator',
    '#title' => $this->t('Operator'),
   
    '#default_value' =>(isset($record['operator'])) ? $record['operator'] : [],
    '#tags' => TRUE,    
   
];
    
     $form['topwrap']['basic']['filter_boat'] = [
    '#type' => 'entity_autocomplete',
    '#target_type' => 'boat',
    '#placeholder' => 'Boat',
    '#title_display' => 'invisible',
    '#required' => false,
    '#title' => $this->t('Boat'),
    '#ajax' => array(
          'callback' => array($this, 'filterSailData'),
          'event' => 'change',
        ),
    '#attributes' => [
        'class' => [
          'use-ajax',
        ],
    ],
    '#default_value' =>(isset($record['boat'])) ? $record['boat'] : [],
    '#tags' => TRUE,    
   
];
    $form['topwrap']['datewrap'] = array(
  '#type' => 'container',
  '#attributes' => array('class' => array('container-datewrap' , 'option-box d-flex  flex-1')),
); 

// $form['topwrap']['datewrap']['filter_section'] = [
//    '#type' => 'entity_autocomplete',
//    '#target_type' => 'section',
//    '#placeholder' => 'Section',
//    '#title_display' => 'invisible',
//    '#required' => false,
//    '#title' => $this->t('Section'),
//    '#ajax' => array(
//          'callback' => array($this, 'filterSailData'),
//          'event' => 'change',
//        ),
//    '#attributes' => [
//        'class' => [
//          'use-ajax',
//        ],
//    ],
//    '#default_value' =>$section,
//    '#tags' => TRUE,    
//   
//]; 
 
 $nids = \Drupal::entityQuery('section')
    ->execute();
$controller = \Drupal::entityTypeManager()->getStorage('section');
$sections = $controller->loadMultiple($nids);
$allowedValues = [];
foreach($sections as $section){
    $allowedValues[$section->id->value]= $section->label->value;
}
 
         $form['topwrap']['datewrap']['section_id'] = [
          '#type' => 'select',
          '#title_display' => 'invisible',
          '#required' => false,
          '#title' => $this
            ->t('Select Status'),
          '#ajax' => array(
          'callback' => array($this, 'filterSailData'),
          'event' => 'change',
        ),
    '#attributes' => [
        'class' => [
          'use-ajax',
        ],
    ],
          '#default_value' =>(isset($record['section'])) ? $record['section'] : 1,
          '#options' => $allowedValues,
        ];
    
    $form['topwrap']['datewrap']['filter_start'] =
      [
        '#type' => 'datetime',            
        '#required' => false,
        '#title_display' => 'invisible',
        
        '#ajax' => array(
          'callback' => array($this, 'filterDateData'),
          'event' => 'change',
        ),  
    
        '#date_date_element' => 'date', // hide date element 
        '#date_time_element' => 'none', // you can use text element here as well 
        '#date_time_format' => 'H:i:A',
        '#default_value' => (isset($record['start'])) ? $record['start'] : '',
      //  '#date_timezone' => 'Asia/Kolkata',
      ];
        

	 $form['#prefix'] = '<div class="form-div-filter" id="form-div-filter">';
	 $form['#suffix'] = '</div>';
	 $form['#attached']['library'][] = 'core/drupal.dialog.ajax';
	
    return $form;

  }
  
   /**
   * {@inheritdoc}
   */
  public function validateForm(array & $form, FormStateInterface $form_state) {
        //print_r($form_state->getValues());exit;
      
      
		
  }
 
  public function filterDateData(array $form, FormStateInterface $form_state) {
    $response = new AjaxResponse();
    $field = $form_state->getValues();
      $boat_id = $field['filter_boat'][0]['target_id'];
      $operator_id = $field['filter_operator'][0]['target_id'];
      $date = $field['filter_start']['date'];
    // If there are any form errors, re-display the form.
    if ($form_state->hasAnyErrors()) {
      $response->addCommand(new ReplaceCommand('#form-div-filter', $form));
    }
    else {
    // UPDATEDATA
    //  $response->addCommand(new OpenModalDialogCommand("Success!", '<pre>'.print_r($field, true).'</pre>', ['width' => 800]));
     // return $response;
       $response->addCommand(new \Drupal\Core\Ajax\InvokeCommand('html', 'refreshDateCalendar',array($boat_id, $operator_id,$date)));
    }

    return $response;
  }
  
   public function filterSailData(array $form, FormStateInterface $form_state) {
    $response = new AjaxResponse();
    $field = $form_state->getValues();
//     $response->addCommand(new OpenModalDialogCommand("Success!", "<pre>".print_r($field, true)."<pre>", ['width' => 800]));
//     return $response;
      $boat_id = $field['filter_boat'][0]['target_id'];
      $operator_id = $field['filter_operator'][0]['target_id'];
      $section_id = $field['section_id'];
    // If there are any form errors, re-display the form.
    if ($form_state->hasAnyErrors()) {
      $response->addCommand(new ReplaceCommand('#form-div-filter', $form));
    }
    else {
    // UPDATEDATA
   //   $response->addCommand(new OpenModalDialogCommand("Success!", 'The Sail has been updated.', ['width' => 800]));
       $response->addCommand(new \Drupal\Core\Ajax\InvokeCommand('html', 'refreshCalendar',array($boat_id, $operator_id, $section_id)));
    }

    return $response;
  }
  
  
  /**
   * {@inheritdoc}
   */
 public function submitForm(array & $form, FormStateInterface $form_state) {
	
  }

}
  
