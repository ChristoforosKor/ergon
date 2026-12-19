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
  *  Class that save the state for  step 10.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class SaveStepState10 implements isavestep { 
    public static function saveStep(JTable $projectState, JRegistry $state, JTable $project= null)
    {

            $id = $projectState->id;
            $idNextStep = $projectState->idNextStep;
            $idNextState =   self::getStatefAfterVisit($idNextStep);
            $idProjectStepState = $projectState->idProjectStepState;
            $projectState->idProjectStepState = 3;
            $projectState->stateComments = '';
            $res = $projectState->store();
            if(!$res) 
            {
                $state->set('errors', $projectState->getErrors());
            }
            else
            {
                if($idProjectStepState == 1)
                {
                    $projectState->load($id);
                    $projectState->stateRecordedDate =  date('Y-m-d h:i:s');
                    $projectState->stateDate = $projectState->stateRecordedDate;
                    $projectState->idProjectStep =  self::getNextStep($idNextStep);
                    
                    if($idNextState == 5)
                    {
                        $projectState->idProjectStepState = 5;
                    }
                    else 
                    {
                        $projectState->idProjectStepState = 1;
                    }
                  
                    //$projectState->idProjectState = $idNextState;
                    $projectState->id = null;        
                    $res = $projectState->store();
                    if(!$res)
                    {
                        $state->set('errors', $projectState->getErrors());
                    }
                }
                else
                {
                    
                }
            }
    }
    
    
    private static function getStatefAfterVisit($idNextStep)
    {
        switch($idNextStep)
        {
            case 3:
            case 4: return 4;
            case 5: return 5;
                
        }
    }
    
    private static function getNextStep($idNextStep)
    {
        switch($idNextStep)
        {
            case 3 : return 4;
            case 4 : return 6;
            default: return 3;
        }
    }
}
?>