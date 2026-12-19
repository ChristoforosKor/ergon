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


class SaveStepState7 implements isavestep { 
    
    public static function saveStep(JTable $projectState, JRegistry $state, JTable $project= null)
    {
        $idProjectStepState = $projectState->idProjectStepState;
        if($idProjectStepState > 1)
        {
            return;
        }
        $idProjectState = $projectState->idProjectState;
        if($idProjectState == 10)
        {
            $projectState->idProjectStepState = 3;
        }
        else 
        {
            $projectState->idProjectStepState = 5;
        }        
        $res = $projectState->store();
        if(!$res)
        {
            $state->set('errors', $projectState->getErrors());
        }
        else
        {
            
            $idProject = $projectState->idProject;
            if(Utils::getCurrentStep(JFactory::getDbo(), $idProject) == 7)
            {
                if($idProjectState == 10)
                {
                    $projectState->id = null;
                    $projectState->stateRecordedDate = date('Y-m-d h:i:s');
                    $projectState->stateDate = $projectState->stateRecordedDate;
                    $projectState->idProjectState = 12;
                    $projectState->idProjectStep = Utils::getNextImplementationStep($project->idProjectType, 0);
                    $projectState->idProjectStepState = 1;
                    $projectState->idProject = $idProject;
                    $projectState->stateComments = '';
                }
                $res = $projectState->store();
                if(!$res)
                {
                    $state->set('errors', $projectState->getErrors());
                }
            }
        }
    }
}