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


class SaveStepState6 implements isavestep { 
    
    public static function saveStep(JTable $projectState, JRegistry $state, JTable $project= null)
    {
        
           
        
       
            $idNextStep = $projectState->idNextStep;
            //$projectState->idProjectStepState = 3;
            $tempDate = $projectState->stateDate;
            $dt = DateTime::createFromFormat('d/m/Y H:i', $tempDate);
            $projectState->stateDate = $dt->format('Y-m-d H:i:s');
            $projectState->idProjectStepState = 3;
            $tempComments = $projectState->stateComments;
            $projectState->stateComments = '';
            $res = $projectState->store();
            
            if(!$res)
            {
                $state->set('errors', $projectState->getErrors());
            }
            else
            {
                $idProject = $projectState->idProject;
                $res = $projectState->load(array('idProject'=>$projectState->idProject, 'idProjectStep'=>'4'));
                if(!$res)
                {
                    $projectState->load(array('idProject'=>$projectState->idProject, 'idProjectStep'=>'2'));
                    $idStepToGo = ($projectState->idNextStep == 3 ? 4 : 7);
                    $projectState->id = null;
                    $projectState->stateRecordedDate = date('Y-m-d h:i:s');
                    $projectState->stateDate = $projectState->stateRecordedDate;
                    
                    $projectState->stateComments = $tempComments;
                    //$projectState->idProjectStep = 7;
                    $projectState->idProjectStep = $idStepToGo;
                    $projectState->idProjectStepState = 1;
                    $projectState->idProject = $idProject;
                    $projectState->idNextStep = $idNextStep;
                    $projectState->idProjectState = 4;
                    $res = $projectState->store();

                    if(!$res)
                    {

                        $state->set('errors', $projectState->getErrors());
                    }

                }
            }
        }
    
}

?>