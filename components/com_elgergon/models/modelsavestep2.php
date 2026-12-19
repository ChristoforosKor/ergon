<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave2.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/notifications/notificatorimmediatelyfactory.php';
 
 /**
  * Super class for all classes that saves a step.
  * @package e-logism.joomla.ergon.site;
  * @subpackage models
  * @author Christoforos J. Korifidis
  * 
  */
  
 class ModelSaveStep2 extends ModelSave2
 { 
     protected $saveClassName = null;    
     public function    saveStep($idStep, JTable $projectState, JRegistry $state, JTable $project = null)
     {
         if($this->saveClassName == null):
             require_once 'savestepstate' . $idStep . '.php';
             $saveClassName = 'SaveStepState' . $idStep;
         endif;
        
       
        $saveClassName::saveStep($projectState, $state, $project);
        if($state->get('edit',0) == 0):
            if($projectState->idProjectStepState == 1):
               $notifier =  NotificatorImmediatelyFactory::getNotificator($projectState->id);
               if($notifier != null):
                   $notifier->sendMails();
               endif;
            endif;
        endif;
                
     }
}