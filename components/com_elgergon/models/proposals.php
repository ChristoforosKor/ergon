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



class ElgergonModelProposals extends JModelDatabase{ 
    function getState() 
    {
       
        $state = parent::getState();
        $idProjectState =  $state->get('idProjectState', 0);
        $idProject = $state->get('idProject');
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("distinct p.id, p.idProjectState, p.proposalFile, proposalSheet, replace(proposalSheet, 'images/elgergon/files/','') as sheeTitle, p.proposalTitle, p.comments, pr.proposalRank, p.idProposalType")
                ->from('#__elg_ergon_projectstates_proposals p')
                ->innerJoin('#__elg_ergon_projects_projectsstates ps on p.idProjectState= ps.id')
                ->leftJoin('#__elg_ergon_proposalrank pr on p.idProposalRank = pr.id')
                ->where('p.idProjectState = ' . $idProjectState . ' and idProposalType in (1,2, 3)' );
     
        $db->setQuery($query);
        $data->set1 = $db->loadObjectList();
        $query->clear();
        
        $query->select("distinct pt.id as idProposalType, pt.proposalType, pt.proposalCode as proposalCodeType, p.id, p.idProposalType, p.proposal, p.proposalCode, pp.idProjectType ")
                ->from("#__elg_ergon_proposaltype pt")
                ->innerJoin("#__elg_ergon_proposaltype_projecttype pp on pt.id = pp.idProposalType and idType in (1)")
                ->innerJoin("#__elg_ergon_projecttypes prt on pp.idProjectType = prt.id")
                ->innerJoin("#__elg_ergon_projects pr on pr.idProjectType = prt.id and pr.id ="  . $idProject)
                ->innerJoin("#__elg_ergon_proposal p on pt.id = p.idProposalType")
                -> order(' proposalType, proposal');
       // echo $query -> dump();
        $db->setQuery($query);
        $data->set2 = $db->loadObjectList();
       
        $query->clear(); 
        $query->select("count(*) as cnt")
                ->from("#__elg_ergon_proposaltype pt")
                ->innerJoin("#__elg_ergon_proposaltype_projecttype pp on pt.id = pp.idProposalType and idType =2")
                ->innerJoin("#__elg_ergon_projecttypes prt on pp.idProjectType = prt.id")
                ->innerJoin("#__elg_ergon_projects pr on pr.idProjectType = prt.id and pr.id ="  . $idProject);
       
        $db->setQuery($query);
        $data->set3 = $db->loadResult();
        $query -> clear();
        $query -> select('id')->from('#__elg_ergon_projects_projectsstates')->where('idProject = ' . $idProject . ' and idProjectStep = 2');
        $db ->setQuery($query);
        $data -> set4 =  $db -> loadResult();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $query->clear();
        $query->select('id')->from('#__elg_ergon_projects_projectsstates')->where('idProjectStep=2 and idProjectStepState = 3 and idProject=' . $idProject);
        $idMeasurement = $db->loadResult();
        $state = DataUtils::getHypsometriesForProjectType($db, $idMeasurement, $state);
        $state->set('data', $data);
         
        
        $canGoForward = false; 
        $query->clear();
        $query->select('count(*) as cnt')->from('#__elg_ergon_projectstates_proposals')->where('idProjectState=' . $idProjectState . ' and idProposalType =1');
        $r0 = $db->loadResult();
        if($r0 != null && $r0 > 0)
        {
            $canGoForward = true;
            $state->set('canGoForward', true);
        }
        return $state;
    }
}