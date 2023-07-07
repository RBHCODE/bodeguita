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

/**
 * Provides the form for edit students.
 */
class sailFormAjax extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'sharif_sail_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state,$record = NULL) {
$triggering_element = $form_state->getTriggeringElement();
    $allowedValues = [];
$entityType = 'sail';
//$fieldName = 'field_sail_status';
//$fields = \Drupal::service('entity_field.manager')->getFieldDefinitions($entityType, 'sail');
//if (array_key_exists($fieldName, $fields)) {
//  /** @var \Drupal\field\Entity\FieldConfig $fieldConfig */
//  $fieldConfig = $fields[$fieldName];
//  $allowedValues = $fieldConfig->getSetting('allowed_values');
//}

    $language = \Drupal::languageManager()->getLanguages();

    if(isset($record['id'])){
		$form['id'] = [
		  '#type' => 'hidden',
		  '#attributes' => array(
             'class' => ['txt-class'],
           ),
		  '#default_value' => (isset($record['id'])) ? $record['id'] : '',
		];
	}
          if(isset($record['eid'])){
		$form['eid'] = [
		  '#type' => 'hidden',
		  '#attributes' => array(
             'class' => ['txt-class'],
           ),
		  '#default_value' => (isset($record['eid'])) ? $record['eid'] : '',
		];
	}
    
   
        
    $form['operator'] = [
    '#type' => 'entity_autocomplete',
    '#required' => true,
    '#target_type' => 'operator',
    '#title' => $this->t('Operator'),
    '#ajax' => [
        'callback' => [$this, 'reloadBoat'],
        'event' => 'change',
        'wrapper' => 'boat-field-wrapper',
      ],
    '#placeholder' => $this->t('Type name of agency.'),
    '#default_value' =>(isset($record['operator'])) ? $record['operator'] : [],
    '#tags' => TRUE,    
   
];
    
     $nids = \Drupal::entityQuery('boat')
    ->execute();
$controller = \Drupal::entityTypeManager()->getStorage('boat');
$boats = $controller->loadMultiple($nids);
$allowedValues = [];
foreach($boats as $boat){
    $allowedValues[$boat->id->value]= $boat->label->value;
}
    
     $form['boat'] = [
    '#type' => 'select',
     '#options' => $allowedValues,
    '#required' => true,
    '#prefix' => '<div id="boat-field-wrapper">',
    '#suffix' => '</div>',     
    '#title' => $this->t('Boat'),
    '#placeholder' => $this->t('Type name of boat.'),     
    '#description' => $this->t('Select a Boat.'),
    '#default_value' =>(isset($record['boat'])) ? $record['boat'] : [],
    '#tags' => TRUE,    
   
];
     
      $form['dock'] = [
    '#type' => 'entity_autocomplete',
    '#required' => true,
    '#target_type' => 'dock',
    '#title' => $this->t('Dock'),
    '#description' => $this->t('Select Dock.'),
    '#default_value' =>(isset($record['dock'])) ? $record['dock'] : [],
    '#tags' => TRUE,    
   
];
      $form['status'] = array(
    '#type' => 'entity_autocomplete',
    '#title' => t('Sail Status'),
    '#target_type' => 'taxonomy_term',
    '#default_value' =>(isset($record['status'])) ? $record['status'] : '',
    '#selection_settings' => [
        'include_anonymous' => FALSE,
        'target_bundles' => array('sail_'),
    ],
);


//        $form['status'] = [
//          '#type' => 'select',
//          '#required' => true,
//          '#title' => $this
//            ->t('Select Status'),
//          '#default_value' =>(isset($record['status'])) ? $record['status'] : '',
//          '#options' => $allowedValues,
//        ];
        
	
         
	$form['start'] =
          [
            '#type' => 'datetime',
            '#title' => $this->t("Arival Time"),
            '#required' => false,
            //'#default_value' => $item['title'],
            '#date_date_element' => 'date', // hide date element 
            '#date_time_element' => 'time', // you can use text element here as well 
            '#date_time_format' => 'H:i:A',
            '#default_value' => (isset($record['start'])) ? $record['start'] : '',
          //  '#date_timezone' => 'Asia/Kolkata',
          ];
        
        $form['end'] =
          [
            '#type' => 'datetime',
            '#required' => true,
            '#title' => $this->t("Departure Time"),
            //'#default_value' => $item['title'],
            '#date_date_element' => 'date', // hide date element 
            '#date_time_element' => 'time', // you can use text element here as well 
            '#date_time_format' => 'H:i:A',
            '#default_value' => (isset($record['end'])) ? $record['end'] : '',
          ];
        
         $form['codigo'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Codigo'),
      '#required' => TRUE,
      '#maxlength' => 20,
	  '#attributes' => array(
       'class' => ['txt-class'],
       ),
      '#default_value' => (isset($record['codigo'])) ? $record['codigo'] : '',
    ];    
        
//        
//        $form['permanant'] = array(
//  '#type' => 'checkbox',
//  '#title' => $this
//    ->t('Permanant'),
//  '#default_value' => (isset($record['permanant'])) ? $record['permanant'] : '',
//);
	
	
    $form['actions']['#type'] = 'actions';
    $form['actions']['Save'] = [
      '#type' => 'submit',
      '#button_type' => 'primary',
	   '#attributes' => [
        'class' => [
          'use-ajax',
          'btn btn-sail-dialog',
        ],
      ],
	  '#ajax' => ['callback' => '::adUpdateSailData'] ,
      '#value' => (isset($record['fname'])) ? $this->t('Update') : $this->t('Save') ,
    ];
	
	 
	
	 $form['#prefix'] = '<div class="form-div-edit" id="form-div-edit">';
	 $form['#suffix'] = '</div>';
	
	 $form['#attached']['library'][] = 'core/drupal.dialog.ajax';
    return $form;

  }
  
  
  public function reloadBoats($operator){
       $response = new AjaxResponse();
             $response->addCommand(new OpenModalDialogCommand("Success!", "<pre>".print_r($operator, true)."<pre>", ['width' => 800]));
     return $response;
           $nids = \Drupal::entityQuery('boat')
    ->execute();
$controller = \Drupal::entityTypeManager()->getStorage('boat');
$boats = $controller->loadMultiple($nids);
$allowedValues = [];
foreach($boats as $boat){
    $allowedValues[$boat->id->value]= $boat->label->value;
}
  }
  
   public function reloadBoat(array $form, FormStateInterface $form_state) {
       $field = $form_state->getValues();
       $operatorid  = $field['operator'][0]['target_id'];
       if($operatorid){
           $nids = \Drupal::entityQuery('boat')
           ->condition('operator', $operatorid)      
    ->execute();
$controller = \Drupal::entityTypeManager()->getStorage('boat');
$boats = $controller->loadMultiple($nids);
$allowedValues = [];
foreach($boats as $boat){
    $allowedValues[$boat->id->value]= $boat->label->value;
}
       }
       $form['boat']['#options'] = $allowedValues;
      
    return $form['boat'];
  }

  
   /**
   * {@inheritdoc}
   */
  public function validateForm(array & $form, FormStateInterface $form_state) {
        //print_r($form_state->getValues());exit;
      
      
		
  }
 
  public function adUpdateSailData(array $form, FormStateInterface $form_state) {
    $response = new AjaxResponse();

    // If there are any form errors, re-display the form.
    if ($form_state->hasAnyErrors()) {
      $response->addCommand(new ReplaceCommand('#form-div-edit', $form));
    }
    else {
		
	$field = $form_state->getValues();
        
//           $response->addCommand(new OpenModalDialogCommand("Success!", '<pre>'.print_r($field, true).'</pre>', ['width' => 800]));
//      return $response;
	
        $saildId ='';
        $sid = (isset($field['id'])) ? $field['id'] : 0;
        $eid = (isset($field['eid'])) ?  $field['eid'] : '';
         $tz = date_default_timezone_get();
         $tzs = new TimezoneService();
        $starttime = $tzs->utcToLocal($field['end'], $tz);
        $endtime = $tzs->utcToLocal($field['end'], $tz,'Y-m-d\TH:i:s',  '+29 minutes');
        $scontroller = \Drupal::entityTypeManager()->getStorage('sail');
       if($sid){
           $saildId = $sid;
           $sail = $scontroller->load($sid);
       }else{
           $node = [
            'type'        => 'sail',
            'label'       => "Dynamic label {$field['codigo']}",
          ];
         $sail = $scontroller->create($node);
       }
        $sail->boat->target_id = $field['boat'];
        $sail->dock->target_id = $field['dock'][0]['target_id'];
        $sail->operator->target_id = $field['operator'][0]['target_id'];
        $sail->field_codigo->value = $field['codigo'];
        $sail->field_status->target_id = $field['status'];
        $sail->arrival_time->value = gmdate("Y-m-d\TH:i:s", strtotime($field['start']));
        $sail->field_departure_time->value = gmdate("Y-m-d\TH:i:s", strtotime($field['end']));
        $did = $field['dock'][0]['target_id'];
        $resourse = [$did];
        $sail->save();
        $val['eid'] = $sail->id->value;
        $val['id'] = $eid;
	$title = theme_sail_title($sail);
        $des = theme_sail_des($sail, $val);
    // UPDATEDATA
      $response->addCommand(new OpenModalDialogCommand("Success!", 'The Sail has been updated.', ['width' => 800]));
	//  $render_array = \Drupal::formBuilder()->getForm('Drupal\dn_students\Form\StudentTableForm','All');
	
	
//	  $response->addCommand(new HtmlCommand('.result_message','' ));
//	   $response->addCommand(new \Drupal\Core\Ajax\AppendCommand('.result_message', $render_array));
//	   $response->addCommand(new \Drupal\Core\Ajax\InvokeCommand('.pagination-link', 'removeClass', array('active')));
//	   $response->addCommand(new \Drupal\Core\Ajax\InvokeCommand('.pagination-link:first', 'addClass', array('active')));
       $response->addCommand(new \Drupal\Core\Ajax\InvokeCommand('html', 'sailCreateEvent',array( $title)));
    }

    return $response;
  }
  
  
  /**
   * {@inheritdoc}
   */
 public function submitForm(array & $form, FormStateInterface $form_state) {
	
  }

}
  
