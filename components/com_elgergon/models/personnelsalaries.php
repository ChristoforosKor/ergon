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
class ElgergonModelPersonnelSalaries extends JModelDatabase{
    public function getState() {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        

        $query->select("IF(ceil(( dayofyear(imp.implementationDate) + dayofweek(date_format(imp.implementationDate, '%Y-01-01')) )/7) > 52, YEAR(imp.implementationDate)+1, YEAR(imp.implementationDate)) as implementationYear, 
        IF(ceil(( dayofyear(imp.implementationDate) + dayofweek(date_format(imp.implementationDate, '%Y-01-01')) )/7) > 52, 1, ceil(( dayofyear(imp.implementationDate) + dayofweek(date_format(imp.implementationDate, '%Y-01-01')) )/7)) as implementationWeek,
        case when dayofweek(imp.implementationDate) < 7 then  date_sub(imp.implementationDate, interval dayofweek(imp.implementationDate) day) else imp.implementationDate  end as weekstart, 
        case when dayofweek(imp.implementationDate) < 7 then  date_add(imp.implementationDate, interval (6 - dayofweek(imp.implementationDate)) day) else date_add(imp.implementationDate, interval 6 day)  end as weekend,
          year(imp.implementationDate) as implementationYear,
            sum(dayCost) as dayCost, sum(overCost) as overCost, sum(dayCost + overCost + insurance) as amount, sum(insurance) as sumInsurance")
        ->from('#__elg_ergon_personnel_salaries ps')
        ->innerJoin('#__elg_ergon_projectstates_implementation imp on ps.idImplementation = imp.id')
        ->group('implementationYear, implementationWeek,weekstart, weekend')
        ->order('implementationYear, implementationWeek');
        $filters = DataUtils::getFiltersData();      
        $where2 =  ' imp.implementationDate >= ' . $db->quote($filters->paymentDateFrom); //$db->quote($monday);
        $and = ' and ';
        $where2 .= $and . '  imp.implementationDate <= ' . $db->quote($filters->paymentDateTo);  //$db->quote( $sunday . ' 23:59:59');
        
        if($filters->idProject >0 )
        {
            $where2 .= $and . ' ps.idProject = '  . $filters->idProject;
            $and = ' and ';
        }
        if($filters->idPersonnel >0 )
        {
            $where2 .= $and . '  idExternalPartner = '  . $filters->idPersonnel;
            $and = ' and ';
        }
        $query->where($where2);
        $db->setQuery($query);
       //  echo $query->dump();
        $form['salaryfilters'] = JForm::getInstance('salaryfilters', Utils::getDefaultFormPath() .'/salaryfilters.xml');
        $form['salaryfilters']->setValue('paymentDateFrom', null, $filters->paymentDateFrom);
        $form['salaryfilters']->setValue('paymentDateTo', null, $filters->paymentDateTo);
        $form['salaryfilters']->setValue('idPersonnel', null, $filters->idPersonnel);
        $form['salaryfilters']->setValue('idProject', null, $filters->idProject);
        $state->set('forms', $form);
        $state->set('data', $db->loadObjectList());
        return $state;
    }
}