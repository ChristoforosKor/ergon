<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require 'datautils.php';
 /**
  * Proposals model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */



class ElgergonModelFilelist extends JModelDatabase{ 
    function getState() 
    {
        $state = parent::getState();
        $idProjectState =  $state->get('idProjectState', 0);
        // $idProject = $state->get('idProject');
       
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query -> select(" p.idProjectType,p.id ") 
        ->  from (' #__elg_ergon_projects_projectsstates ps ' )
        -> innerJoin ('#__elg_ergon_projects  p on p.id = ps.idProject where ps.id = ' . $idProjectState );
     
        $db->setQuery($query);
        $project = $db->loadObject();
        $query->clear();
        $idProjectType = $project -> idProjectType;
        if ( $idProjectType !== null)
        {
            $idProject = $project -> id;
        
            $query->select("pt.proposalType, psp.proposalFile, psp.proposalTitle, psp.idProjectState , ptpt.idProjectType, pt.id as idProposalType, psp.id")
            -> from("#__elg_ergon_proposaltype_projecttype ptpt")
            -> innerJoin(" #__elg_ergon_proposaltype pt on pt.id = ptpt.idProposalType  and ptpt.idProjectType = " . $idProjectType )
            -> leftJoin ("#__elg_ergon_projectstates_proposals psp on psp.idProJectState = " . $idProjectState . " and psp.idProposalType = pt.id");
       
            $db->setQuery($query);
            $data->files = $db->loadObjectList();
        }
        else
        {
            $data -> files = [];
        }
//        $query->clear(); 
//        $query->select("count(*) as cnt")
//                ->from("#__elg_ergon_proposaltype pt")
//                ->innerJoin("#__elg_ergon_proposaltype_projecttype pp on pt.id = pp.idProposalType and idType =2")
//                ->innerJoin("#__elg_ergon_projecttypes prt on pp.idProjectType = prt.id")
//                ->innerJoin("#__elg_ergon_projects pr on pr.idProjectType = prt.id and pr.id ="  . $idProject);
       
//        $db->setQuery($query);
//        $data->set3 = $db->loadResult();
//        $query -> clear();
//        $query -> select('id')->from('#__elg_ergon_projects_projectsstates')->where('idProject = ' . $idProject . ' and idProjectStep = 2');
//        $db ->setQuery($query);
//        $data -> set4 =  $db -> loadResult();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $data -> idProject = $idProject;
//        $query->clear();
//        $query->select('id')->from('#__elg_ergon_projects_projectsstates')->where('idProjectStep=2 and idProjectStepState = 3 and idProject=' . $idProject);
//        $idMeasurement = $db->loadResult();
//        $state = DataUtils::getHypsometriesForProjectType($db, $idMeasurement, $state);
        $state->set('data', $data);
         
        
//        $canGoForward = false; 
//        $query->clear();
//        $query->select('count(*) as cnt')->from('#__elg_ergon_projectstates_proposals')->where('idProjectState=' . $idProjectState . ' and idProposalType =1');
//        $r0 = $db->loadResult();
//        if($r0 != null && $r0 > 0)
//        {
//            $canGoForward = true;
//            $state->set('canGoForward', true);
//        }
        return $state;
    }
}