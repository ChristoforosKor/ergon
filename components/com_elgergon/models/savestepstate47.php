<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/models/isavestep.php';

 /**
  *  Class that save the state for  step 2.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class SaveStepState47 implements isavestep { 
    
    public static function saveStep(JTable $projectState, JRegistry $state, JTable $project= null)
    {
         
           // $tempDate = $projectState->stateDate;
           // $tempComments = $projectState->stateComments;
            $id = $projectState->id;
            $db = JFactory::getDbo();
            $query = $db->getQuery(true);
            $db->setQuery($query);
            $query->select('idProjectStep')->from('#__elg_ergon_projects_projectsstates')->where('idProjectStep in(4,6) and idProject = ' . $projectState->idProject);
            $idNextStepExist = $db->loadObject();
           
            if($idNextStepExist == null)
            {
                $projectState->load($id);
                if($projectState->idProjectState == 0) $projectState->idProjectState = null;
              //  $projectState->stateDate = null;
              //  $projectState->stateComments = null;
                $projectState->idProjectStepState = 3;
                 $res = $projectState->store();
            }
            $idProject = $projectState->idProject;
            
            //exit();
           
                       
            if(!$res)
            {
                $state->set('errors', $projectState->getErrors());
            }
            else
            {
                
                if($idNextStepExist == null)
                {
                    $id = $projectState->id;
                
               
                    $query->update('#__elg_ergon_projects_projectsstates')
                    ->set('idProjectStepState=4')
                    ->where('idProjectStep= 4 and id < ' . $id  . ' and idProject = ' . $idProject);
               
                    $db->execute();
                    $projectState->id = null;
                    $projectState->stateComments = '';
                    $projectState->stateRecordedDate =  date('Y-m-d h:i:s');
                    // $dt = DateTime::createFromFormat('d/m/Y H:i', $tempDate);
                    $projectState->stateDate = $projectState->stateRecordedDate; //$dt->format('Y-m-d H:i:s');
                    $query->clear();
                    $query->select('idNextStep')->from('#__elg_ergon_projects_projectsstates')->where('idProject=' . $projectState->idProject . ' and idProjectStep = 2');
                    $db->setQuery($query);
                    $idNextStep = $db->loadResult();
                   
                    
                    if($idNextStep != null)
                    {
                       if($idNextStep == 4 || $idNextStep == 8 )
                        {
                            $projectState->idProjectStep = 6;
                        }
                        elseif ( $idNextStep == 11 ) {
                            $projectState->idProjectStep = 12;
                        }
                        else 
                        {
                            $projectState->idProjectStep = 4;
                        } 
                    }
                   
                    $projectState->idNextStep = $idNextStep;
                    $projectState->idProjectState = 6;
                    $projectState->idProjectStepState = 1;
                    $res = $projectState->store();
                }
            }

    }  
}