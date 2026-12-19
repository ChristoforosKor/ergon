<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPayments extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data= new stdClass();
        
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $searchProject = DataUtils::getNullFilterMaterials();
        $inp = JFactory::getApplication()->input;
        $searchProject->paymentDateFrom = $inp->getString('paymentDateFrom','');
        $searchProject->paymentDateTo = $inp->getString('paymentDateTo','');
        $searchProject->idProject = $inp->getInt('idProject', 0);
        $searchProject->idProjectType = $inp->getInt('idProjectType', 0);
        $searchProject->idPaymentType = $inp->getInt('idPaymentType', 0);
        $searchProject->idCustomer = $inp->getInt('idCustomer', 0);
        $searchProject->customer = $inp->getString('customer', '');
        $searchProject->telephone = $inp->getString('telephone', '');
       
        
       
        $query->select("pr.idCustomer, c.surname, c.firstname, jpa.idProject, prt.projectType, jpa.idProjectState, jd.cost , sum(amount) as amount, jd.costVat, jd.insuranceCost, ppr.proposalTitle")
                ->from("#__elg_ergon_projectstates_jobdeals_payments jpa")
                ->innerJoin("#__elg_ergon_projectstates_jobdeals jd on jpa.idJobdeal = jd.id")
                ->innerJoin("#__elg_ergon_paymenttypes pt on jpa.idPaymentType = pt.id")
                ->innerJoin("#__elg_ergon_projects pr on jd.idProject = pr.id")
                ->innerJoin("#__elg_ergon_projecttypes prt on pr.idProjectType = prt.id")
                ->innerJoin("#__elg_ergon_customers c on pr.idCustomer = c.id")
                ->leftJoin("#__elg_ergon_projectstates_proposals ppr on ppr.id = jd.idProposal")
                ->group("jpa.idProject, pr.idCustomer, c.surname, c.firstname, jd.cost, jd.costvat, prt.projectType, jpa.idProjectState, ppr.proposalTitle, jd.insuranceCost")
                ->order("c.surname, c.firstname, projectType");
        
        $where = DataUtils::getFilters($db, $searchProject, 1);
        if($where != '')
        {
            $query->where($where);
        }
        $db->setQuery($query);
      //  echo $query->dump();
        $data->set1 = $db->loadObjectList();
        
        $form['filters'] = JForm::getInstance('paymentfilters', Utils::getDefaultFormPath() .'/filters.xml');
        $form['filters']->setValue('telephone', null, $searchProject->telephone);
        $form['filters']->setValue('idProjectType', null, $searchProject->idProjectType);
        $state->set('forms', $form);
        $state->set('data', $data);
        return $state;
    }
}
?>