<?php
/*------------------------------------------------------------------------
# com_elgergon: e-logism's project managment.
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
defined( '_JEXEC' ) or die( 'Restricted access' );
require_once JPATH_COMPONENT_SITE  . '/models/datautils.php';
class ElgergonModelPersonnelSalariesPercent extends JModelDatabase{
    public function getState() {
        $state = parent::getState();
        $filters = DataUtils::getFiltersData();
        $db = $this->getDb();
        $state->set('forms', ['salaryfilters' => $this -> getForm($filters)]);
        $state->set('data', ['salaries' => $this -> getData($db, $filters)]);
        return $state;
    }
  
    private function getForm($filters)
    {
        $form = JForm::getInstance('salaryfilters', Utils::getDefaultFormPath() .'/salarypercentfilters.xml');
        $form -> setValue('paymentDateFrom', null, $filters -> paymentDateFrom);
        $form -> setValue('paymentDateTo', null, $filters -> paymentDateTo);
        $form -> setValue('idPersonnel', null, $filters -> idPersonnel);
        $form -> setValue('idProject', null, $filters -> idProject);
        return $form;
    }
    
    private function getData($db, $filters)
    {
       
        return $db -> setQuery('select  u.name, jd.percentSalary, p.id, jp.paymentDate, jp.amount, payment_date, pt.paymentType,  wp.amount as salary, wp.fee'
        . ' from #__elg_work_payment wp '
        . ' inner join #__users u on wp.user_id = u.id and wp.payment_date is not null ' 
        . ($filters -> idPersonnel > 0 ? ' and u.id = ' . $filters -> idPersonnel : '' ) 
        . ($filters->paymentDateFrom != '' ? ' and wp.payment_date >= ' . $db -> quote( $filters -> paymentDateFrom ) : '')
        . ($filters->paymentDateTo != '' ? ' and wp.payment_date <= ' . $db -> quote( $filters -> paymentDateTo ) : '')
        . ' inner join #__elg_work_payment_connection wpc on wp.id = wpc.work_payment_id'
        . ' inner join #__elg_ergon_projectstates_jobdeals_payments jp on wpc.connection_id = jp.id and wpc.connection_type_id = 1'
        . ' inner join #__elg_ergon_projectstates_jobdeals jd on jd.id = jp.idJobDeal'
        . ' inner join #__elg_ergon_projects_projectsstates ps on jd.idProjectState = ps.id'
        . ' inner join #__elg_ergon_projects p on ps.idProject = p.id and p.idProjectType = 16 ' . ($filters -> idProject > 0 ? 'and p.id = ' . $filters -> idProject : '')
        . ' inner join #__elg_ergon_paymenttypes pt on jp.idPaymentType = pt.id ') -> loadAssocList();
    }        
            
}