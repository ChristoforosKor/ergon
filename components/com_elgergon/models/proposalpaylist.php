<?php
/*------------------------------------------------------------------------
# com_elgergasia - e-logism job agency application
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/

defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/models/datautils.php';
class ElgergonModelProposalPayList extends JModelDatabase
{ 
    function getState() {
       
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $idProject = $state->get('idProject', 0);       
        $query -> select('pr.id as idProposal, case when jb.id is null then 0 else jb.id end  as idJobDeal, proposalFile, proposalTitle, psj.id as idProjectState , ps.stateComments as psComments, pr.comments,
            p.idProjectType, pr.idProject, sum(ifNull(jp.amount,0)) as amount, round(ifNull(jb.cost,0) + ifNull(jb.costvat, 0) + ifNull(extraFee, 0) + ifNull(jb.insuranceCost, 0) ,2 ) as totalAmount, case when pr.idProposalType = 2 then \'\' else \'1\' end as idProposalTypeType')
            -> from('#__elg_ergon_projectstates_proposals pr')
            -> innerJoin('#__elg_ergon_projects_projectsstates ps on pr.idProjectState = ps.id and pr.idProject = ' . $idProject . ' and ps.idProjectStep = 47 and idProjectStepState = 3')
            -> innerJoin('#__elg_ergon_projects_projectsstates psj on psj.idProject = ps.idProject and psj.idProject = ' . $idProject . ' and psj.idProjectStep= 7 and psj.idProjectStepState != 4')
            -> innerJoin('#__elg_ergon_projects p on psj.idProject = p.id ')
            -> leftJoin('#__elg_ergon_projectstates_jobdeals jb on jb.idProjectState = psj.id and jb.idProposal = pr.id') 
            -> leftJoin('#__elg_ergon_projectstates_jobdeals_payments jp on    jp.idJobDeal = jb.id')
            -> group('pr.id, pr.idProject, p.idProjectType, jb.id, proposalFile, proposalTitle, idProjectState, ps.stateComments, pr.comments, pr.idProposalType, jb.cost, jb.costvat, jb.insuranceCost');
        $db->setQuery($query);		
        $data -> payments = $db -> loadAssocList();
        if( ( $data -> payments[0]['idProjectType'] == 16  || $data -> payments[0]['idProjectType'] == 17 ) &&  $data -> payments[0]['idJobDeal'] !== null):
            $data -> files = $db -> setQuery("select id, idProjectState, proposalFile as filePath, proposalTitle as fileTitle from #__elg_ergon_projectstates_proposals where idProjectState = " . $state -> get('idProjectState')) -> loadAssocList();
        endif;
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $state->set('data', $data);
        return $state;
    }
}