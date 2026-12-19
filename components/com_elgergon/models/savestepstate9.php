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


class SaveStepState9 implements isavestep { 
    
    public static function saveStep(JTable $projectState, JRegistry $state, JTable $project= null)
    {
        
       
        $res = $projectState->store();
        $stateDate = $projectState->stateDate;
        if(!$res)
        {
            $state->set('errors', $projectState->getErrors());
          
        }
        elseif($state->get('formData')->implementation->isComplete > 0)
        {
            
            $db = JFactory::getDbo();
            //if($projectState->idProjectStep == 9)
            if(DataUtils::isImplementationOnLastStep($db, $projectState->idProject))
            {
               
                $projectState->idProjectStep = Utils::getNextImplementationStep($project->idProjectType, 9);//11;
                $projectState->idProjectStepState = 2;
                $idProjectState = $projectState->id;
                 $res = $projectState->store();
                 
                
                
                $query = $db->getQuery(true);
                //$query->clear();
                $query->select("max(m.idPacket) as mp")
                ->from("#__elg_ergon_projectstates_implementation_material m")
                ->innerJoin('#__elg_ergon_projectstates_implementation i on m.idImplementation = i.id')
                ->where("i.idProjectState = " . $idProjectState);
                $db->setQuery($query);
                $mr = $db->loadObject();
                if($mr->mp == null)
                {
                   
                    $idPacket = 1;
                }
                else
                {
                   
                    $idPacket = $mr->mp + 1;
                }
                               
                $query->clear();
                $query->update("#__elg_ergon_projectstates_implementation_material")
                        ->set("idPacket = " . $idPacket . ", packetDate = " . $db->quote($projectState->stateDate) )
                        ->where("idPacket = 0 and idImplementation in (select idImplementation from #__elg_ergon_projectstates_implementation where idProjectState = " . $idProjectState . " ); ");
                $db->setQuery($query);
                $db->execute();
              
                $query->clear();
                $query->update("#__elg_ergon_projectstates_implementation_personnel")
                        ->set("idPacket = " . $idPacket . ", packetDate = " . $db->quote($projectState->stateDate))
                        ->where("idPacket = 0 and idImplementation in (select idImplementation from #__elg_ergon_projectstates_implementation where idProjectState = " . $idProjectState . " ); ");
                $db->setQuery($query);
                $db->execute();
               
            }
            
            if(!$res)
            {
                $state->set('errors', $projectState->getErrors());
               
            }
           
          
        }
        
    }
}

?>