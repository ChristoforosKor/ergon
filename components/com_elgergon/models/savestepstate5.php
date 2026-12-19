<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'isavestep.php';

 /**
  *  Class that save the state for  step 2.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class SaveStepState5 implements isavestep { 
    
    public static function saveStep(JTable $projectState, JRegistry $state, JTable $project= null)
    {
            $tempDate = $projectState->stateDate;
            $tempComments = $projectState->stateComments;
            if($state->get('edit',0) == 0)
            {
                $projectState->idProjectStepState = 3;
                $projectState->idProjectState = null;
                $projectState->stateComments = null;
                $projectState->stateDate = null;
            }
            $res = $projectState->store();
            if(!$res)
            {
                $state->set('errors', $projectState->getErrors());
            }
            else
            {
                if($state->get('edit',0) == 0)
                {
                    $projectState->id = null;
                    $projectState->stateRecordedDate =  date('Y-m-d h:i:s');
                    $dt = DateTime::createFromFormat('d/m/Y H:i', $tempDate);
                    $projectState->stateDate = $dt->format('Y-m-d H:i:s');
                    $projectState->stateComments = $tempComments;
                    $projectState->idNextStep=0;
                    $projectState->idProjectState=8;
                    $projectState->idProjectStep = 7;
                    $projectState->idProjectStepState = 1;
                    $res = $projectState->store();
                }
            }

    }
    
   
}
?>