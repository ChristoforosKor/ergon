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
class ElgergonModelPersonnelSalariesEdit extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $query->select("ep.externalPartner, pim.implementationDate, pim.idProject, pt.projectType, pim.id as idImplemenation
            , pim.idProjectState, ip.idPersonnel, ip.payday, ip.overdue
            ,weekofyear(pim.implementationDate) as yearWeek, DATE_ADD(implementationDate, INTERVAL(1-DAYOFWEEK(implementationDate)) DAY) as weekStart
            ,DATE_ADD(implementationDate, INTERVAL(7-DAYOFWEEK(implementationDate)) DAY) as weekEnd, ep.payday  as dayPayment, ep.overdue as overduePayment, ep.insurance as insurancePayment, c.firstName, c.surname ")
            ->from("#__elg_ergon_externalpartners ep")
            ->innerJoin("#__elg_ergon_projectstates_implementation_personnel ip on ip.idPersonnel = ep.id")
            ->innerJoin("#__elg_ergon_projectstates_implementation pim on pim.id = ip.idImplementation")
            ->innerJoin("#__elg_ergon_projects p on pim.idProject = p.id")
            ->innerJoin("#__elg_ergon_projecttypes pt on pt.id = p.idProjectType")
            ->leftJoin ("#__elg_ergon_personnel_salaries psal on ip.idImplementation = psal.idImplementation  and  ip.idPersonnel =  psal.idExternalPartner")
                ->innerJoin('#__elg_ergon_customers c on p.idCustomer = c.id')
            //->where()
            ->order("implementationDate, externalPartner");
            $where = ' psal.amount is null '; 
            $filters = DataUtils::getFiltersData();
            $where2 = '';        
            $and = ' and  ';
        
        if($filters->paymentDateFrom != '')
        {
            $where2 .=   $and . ' pim.implementationDate >= ' . $db->quote($filters->paymentDateFrom);
            $and = ' and ';
        }
        
        if($filters->paymentDateTo != '')
        {
            $where2 .= $and . '  pim.implementationDate <= ' . $db->quote($filters->paymentDateTo);
            $and = ' and ';
        }
        
        if($filters->idProject >0 )
        {
            $where2 .= $and . '  pim.idProject = '  . $filters->idProject;
            $and = ' and ';
        }
        if($filters->idPersonnel >0 )
        {
            $where2 .= $and . '  ep.id = '  . $filters->idPersonnel;
            $and = ' and ';
        }
        $query->where($where . $where2);
        $db->setQuery($query);
       // echo $query->dump();
        $form['salaryfilters'] = JForm::getInstance('salaryfilters', Utils::getDefaultFormPath() .'/salaryfilters.xml');
        $form['salaryfilters']->setValue('paymentDateFrom', null, $filters->paymentDateFrom);
        $form['salaryfilters']->setValue('paymentDateTo', null, $filters->paymentDateTo);
        $form['salaryfilters']->setValue('idPersonnel', null, $filters->idPersonnel);
        $form['salaryfilters']->setValue('idProject', null, $filters->idProject);
        $state->set('forms', $form);
        $data->personnel = $db->loadObjectList();
     // echo $query->dump();
       // $query->clear();
       // $query->select('id, payday,  overdue, insurance')->from('#__elg_ergon_extranalpartners')->where('idPartnerType = 6');
       // $data->personnelAmount = $db->loadObjectList('id');
        $state->set('data', $data);
        return $state;
    }
}
?>