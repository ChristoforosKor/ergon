<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require 'datautils.php';
 /**
  * Calls model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgergonModelProjectCost extends JModelDatabase{ 
    function getState() 
    {
        $state = parent::getState();
        $idProject = $state->get('id');
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $query->clear();
        $db->setQuery($query);
        $query->select('m.id, m.material, m.code, mu.materialunit, sum(im.quantity) quantity, im.unitPrice, sum(im.cost) as cost')
                ->from('#__elg_ergon_projectstates_implementation_material im')
                ->innerJoin('#__elg_ergon_material m on im.idMaterial = m.id') 
                ->innerJoin('#__elg_ergon_materialunit mu on mu.id = m.idUnit')
                ->innerJoin("#__elg_ergon_projectstates_implementation i on i.id = im.idImplementation and i.idProject = $idProject")
                ->group(' material, code, materialunit, unitPrice, m.id')
                ->having('quantity > 0');
        $data->material = $db->loadAssocList();
        $query->clear();
        $query->select('ep.externalPartner, sum(ps.dayFraction) as dayFraction, sum(ps.dayCost) as dayCost, 
                sum(ps.overHour) as overHour, sum(ps.overCost) as overCost, sum(ps.insurance * ps.dayFraction) as insurance, 
                sum(ps.amount) as amount, sum((ps.dayFraction * ps.insurance) + ps.dayCost + ps.overCost) as total, 
                ep.payday as eppayday, ep.overdue as epoverdue, ep.insurance as epinsurance')    
               ->from('#__elg_ergon_personnel_salaries ps')
               ->innerJoin('#__elg_ergon_externalpartners ep on ep.id = ps.idExternalPartner and ps.idProject=' . $idProject) 
               ->group('ep.externalPartner, ep.payday, ep.overdue, ep.insurance');
        $data->personnel = $db->loadAssocList();
        $query->clear();                                                                   
        $query->select('jdp.id, jdp.paymentDate,  jdp.amount, jpr.proposalTitle, jdp.idJobDeal, jdp.idProjectState, jdp.idProject, jdp.idProposal ')
                ->from('#__elg_ergon_projectstates_jobdeals_payments jdp')
                ->innerJoin('#__elg_ergon_projectstates_jobdeals jd on jd.id = jdp.idJobDeal and jd.idProject=' . $idProject)
		->innerJoin('#__elg_ergon_projectstates_proposals jpr on jd.idProposal = jpr.id ');
				
        $data->payment = $db->loadAssocList();
        
        $query->clear();
        $query->select('jpr.proposalTitle, jd.isNotSuccess, jd.cost, jd.costvat,jd.idProposal, jd.insuranceCost, jd.commission, jd.kefkod') 
                ->from('#__elg_ergon_projectstates_jobdeals jd')
                ->innerJoin("#__elg_ergon_projectstates_proposals jpr on jpr.id = jd.idProposal and jd.idProject = $idProject"); 
        $data->jobdeal = $db->loadAssocList(); // AXIA ERGOU
        $query->clear();
        $query->select('ps.id, ps.stateDate, ps.idProjectStep, ps.idProject, pst.projectStep')
                ->from('#__elg_ergon_projects_projectsstates  ps')
                ->innerJoin('#__elg_ergon_projectsteps pst on ps.idProjectStep = pst.id')
                ->where("idProject = $idProject and ps.id in (select idProjectState from #__elg_ergon_projectstates_hypsometries)")                              
                ->order('ps.stateDate');
        $data->measurements = $db->loadAssocList();
        $query->clear();
        $query->select('ep.externalPartner, sum(ps.payDay) as dayFraction, sum(ps.overdue) as overHour') 
        ->from('#__elg_ergon_projectstates_implementation_personnel ps')
        ->innerJoin("#__elg_ergon_externalpartners ep on ep.id = ps.idPersonnel   and ps.idImplementation in(select id from haedf_elg_ergon_projectstates_implementation where idProject = $idProject)")
        ->group('externalPartner');
        $data->checkPersonel = $db->loadAssocList();
        
        $query -> clear();
        $query -> select("u.name, wp.payment_date, wp.project_id, pt.paymenttype, jp.paymentDate, jp.amount as payAmount, wp.percent, wp.amount")
                -> from ("#__elg_work_payment wp")
                -> innerJoin("#__users u on wp.user_id = u.id and wp.project_id = $idProject")
                -> innerJoin("#__elg_work_payment_connection wc on wp.id = wc.work_payment_id and connection_type_id = 1 and wp.payment_date is not null")
                -> innerJoin("#__elg_ergon_projectstates_jobdeals_payments jp on wc.connection_id = jp.id")
                -> innerJoin("#__elg_ergon_paymenttypes pt on jp.idPaymentType = pt.id")
                -> order("u.name, payment_date, project_id, paymenttype, paymentDate");
        $data -> percentPayments = $db -> loadAssocList();
        
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $data->customerHead = DataUtils::getCustomerHead($db, $query, $idProject);
        $state->set('data', $data);
        return $state;
    }
}
