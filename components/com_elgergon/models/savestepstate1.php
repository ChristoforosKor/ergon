d with son sperm<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 require JPATH_COMPONENT_SITE . '/models/isavestep.php';
 
 /**
  *  Class that save the step1.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class SaveStepState1  implements isavestep { 
    public static function saveStep(JTable $projectState, JRegistry $state, JTable $project = null)
    {
        $res = $project->store();
        if ($res):
            $idProject = $project -> id;
            $existing = JTable::getInstance('projectsstates','Table');
            $res = $existing -> load(array('idProject' => $idProject, 'idProjectStep' => 1));
            if (!$res):
                $projectState -> idProject =$idProject;
                $projectState -> stateRecordedDate =  date('Y-m-d h:i:s');
                if ($projectState -> stateDate == null):
                    $projectState -> stateDate = $projectState -> stateRecordedDate;
                endif;
                if ( $project -> idProjectType == 10 ):
                    $projectState -> idProjectStep = 2;
                else:
                    $projectState -> idProjectStep = 1;
                endif;
                $projectState -> idProjectStepState = 1;
                $res =  $projectState -> store();
                if (!$res):
                    $state -> set('errors', $projectState -> getErrors());
                endif;
              
            else:
                $existing -> stateComments = $projectState -> stateComments;
                $res = $existing -> store();
                if (!$res):
                    $state -> set('errors', $projectState -> getErrors());
                endif;
            endif;
        endif;
    }    
}