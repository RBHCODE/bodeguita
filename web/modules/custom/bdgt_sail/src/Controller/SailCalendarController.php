<?php
namespace Drupal\bdgt_sail\Controller;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Database\Database;
use Drupal\Core\Url;
use Drupal\Core\Routing;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\HtmlCommand;
use Drupal\Core\Ajax\ReplaceCommand;
use Drupal\Core\Ajax\OpenModalDialogCommand;
use Drupal\Core\Form\FormBuilder;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\fullcalendar_view\TimezoneService;

/**
 * Class StudentController.
 *
 * @package Drupal\bdgt_sail\Controller
 */
class SailCalendarController extends ControllerBase {

/**
   * The form builder.
   *
   * @var \Drupal\Core\Form\FormBuilder
   */
  protected $formBuilder;
  protected $tz;
   /**
   * The StudentController constructor.
   *
   * @param \Drupal\Core\Form\FormBuilder $formBuilder
   *   The form builder.
   */
  public function __construct(FormBuilder $formBuilder ) {
    $this->formBuilder = $formBuilder;
    $this->tz = new TimezoneService();
   
  }
/**
   * {@inheritdoc}
   *
   * @param \Symfony\Component\DependencyInjection\ContainerInterface $container
   *   The Drupal service container.
   *
   * @return static
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('form_builder')
    );
  }
  
  /**
   * {@inheritdoc}
   */
  public function manageStudents() {
	$form['form'] = $this->formBuilder()->getForm('Drupal\dn_students\Form\StudentForm');
	$render_array = $this->formBuilder()->getForm('Drupal\dn_students\Form\StudentTableForm','All');
	   $form['form1'] = $render_array;
	    $form['form']['#suffix'] = '<div class="pagination">'.getPager().'</div>';
    return $form;
  }
  /**
   * {@inheritdoc}
   * Deletes the given student
   */
  public function deleteStudentAjax($cid) {
     $res = \Drupal::database()->query("delete from students where id = :id", array(':id' => $cid)); 
	// $render_array = \Drupal::formBuilder()->getForm('Drupal\dn_students\Form\StudentTableForm','All');
	 $render_array = $this->formBuilder->getForm('Drupal\bdgt_sail\Form\StudentTableForm','All');
	$response = new AjaxResponse();
	  //$response->addCommand(new HtmlCommand('.result_message',$render_array ));
	   $response->addCommand(new HtmlCommand('.result_message','' ));
	   $response->addCommand(new \Drupal\Core\Ajax\AppendCommand('.result_message', $render_array));
	   $response->addCommand(new \Drupal\Core\Ajax\InvokeCommand('.pagination-link', 'removeClass', array('active')));
	   $response->addCommand(new \Drupal\Core\Ajax\InvokeCommand('.pagination-link:first', 'addClass', array('active')));
	   
    return $response;

  }
  
  //editRecurringSailAjax
    public function editRecurringSailAjax($cid=0, $eid=0) {
        
    }
   /**
   * {@inheritdoc}
   * update the given student
   */
  public function editSailAjax($cid, $eid) {
    
//	  $conn = Database::getConnection();
//      $query = $conn->select('students', 'st');
//      $query->condition('id', $cid)->fields('st');
//      $record = $query->execute()->fetchAssoc();
      
     
      $record = [];
         $fields = \Drupal::service('entity_field.manager')->getFieldDefinitions('sail', 'sail');
        // dump($fields);
         if($cid){
             $scontroller = \Drupal::entityTypeManager()->getStorage('sail');
             $sail = $scontroller->load($cid);
             $record['id'] = $sail->id->value;
             $record['eid'] = $eid;
             $record['label'] = $sail->label->value;
             $record['operator'] = $sail->operator->entity;
             $record['boat'] = $sail->boat->entity;
             $record['dock'] = $sail->dock->entity;
             $record['status'] = $sail->field_status->entity;
            $record['codigo'] = $sail->field_codigo->value;
           //   dump($sail->arrival_time->value); 
             $tz = date_default_timezone_get();
             $starttime = $this->tz->utcToLocal($sail->arrival_time->value, $tz);
             $endtime = $this->tz->utcToLocal($sail->field_departure_time->value, $tz);
            // dump($starttime);
             $record['start'] = new DrupalDateTime($starttime) ;
             $record['end'] = new DrupalDateTime($endtime);
             $record['permanant'] = $sail->field_permanent->value;
            
            // dump($tz);
             
         }
         
    
	 $render_array = \Drupal::formBuilder()->getForm('Drupal\bdgt_sail\Form\sailFormAjax',$record);
	 //$render_array['#attached']['library'][] = 'dn_students/global_styles';
	$response = new AjaxResponse();
	 $response->addCommand(new OpenModalDialogCommand('Edit Sail', $render_array, ['width' => '800']));
	 
    return $response;
  }

/**
   * {@inheritdoc}
   * Deletes the given student
   */
  
  public function tablePaginationAjax($no){
	  $response = new AjaxResponse();
	  $render_array = \Drupal::formBuilder()->getForm('Drupal\dn_students\Form\StudentTableForm',$no);
	   $response->addCommand(new HtmlCommand('.result_message','' ));
	    $response->addCommand(new \Drupal\Core\Ajax\AppendCommand('.result_message', $render_array));
		
	 
	 return $response;
	  
  }
  
}
