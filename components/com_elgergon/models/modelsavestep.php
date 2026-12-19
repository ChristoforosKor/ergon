<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 require_once JPATH_SITE . '/components/com_elgergon/libraries/joomla/models/modelsave.php';
 require_once JPATH_SITE . '/components/com_elgergon/libraries/joomla/notifications/notificatorimmediatelyfactory.php';
 require_once 'datautils.php';
 /**
  * Super class for all classes that saves a step.
  * @package e-logism.joomla.ergon.site;
  * @subpackage models
  * @author Christoforos J. Korifidis
  * 
  */
  
 class ModelSaveStep extends ModelSave
 { 
     protected $saveClassName = null;
     public function  saveStep($idStep, JTable $projectState, JRegistry $state, JTable $project = null)
     {
         
         if($this->saveClassName == null)
         {
            
             require_once 'savestepstate' . $idStep . '.php';
             $saveClassName = 'SaveStepState' . $idStep;
            
         }
         $saveClassName::saveStep($projectState, $state, $project);
         if($state->get('edit',0) == 0)
         {
            $notifier =  NotificatorImmediatelyFactory::getNotificator($projectState->id);
            if($notifier != null) {
               $notifier->sendMails();
            }
         }
     }
}