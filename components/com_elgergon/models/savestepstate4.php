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


class SaveStepState4 implements isavestep { 
    
    public static function saveStep(JTable $projectState, JRegistry $state, JTable $project= null)
    {
            $tempDate = $projectState->stateDate;
            $tempComments = $projectState->stateComments;
            if($state->get('edit',0) == 0)
            {
                if($projectState->idProjectState == 0) $projectState->idProjectState = null;
                $projectState->stateDate = null;
                $projectState->stateComments = null;
                $idProject = $projectState->idProject;
                $projectState->idProjectStepState = 3;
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
                    $id = $projectState->id;
                    $db = JFactory::getDbo();
                    $query = $db->getQuery(true);
                    $query->update('#__elg_ergon_projects_projectsstates')
                        ->set('idProjectStepState=4')
                        ->where('idProjectStep= 4 and id < ' . $id  . ' and idProject = ' . $idProject);
                    $db->setQuery($query);
                    $db->execute();

                    $projectState->id = null;
                    $projectState->stateComments = $tempComments;
                    $projectState->stateRecordedDate =  date('Y-m-d h:i:s');
                    $dt = DateTime::createFromFormat('d/m/Y H:i', $tempDate);
                    $projectState->stateDate = $dt->format('Y-m-d H:i:s');
                    $projectState->idProjectStep = 5;
                    $projectState->idProjectStepState = 1;
                    $res = $projectState->store();
                }
            }

    }
    
   
}
?>