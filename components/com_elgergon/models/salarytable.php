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


class ElgergonModelSalaryTable extends JModelDatabase {
    function getState() 
    {
      
        $state = parent::getState();
        $weekStart = new DateTime($state->get('weekStart'));
        $weekEnd = new DateTime($state->get('weekStart'));
        $weekEnd->modify('next Friday');
        
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('ep.id as idPartner, ep.externalPartner, group_concat(ps.idProject) as idProject, date(im.implementationDate) as implementationDate,  sum(dayFraction) as sumDayFraction
            , sum(dayCost) as sumDayCost, sum(overHour) as sumOverHour, sum(overCost) as sumOverCost, sum(amount) as sumAmount
            , ifNull(ep.payday,0) as payday, ifNull(ep.insurance, 0) as insurance, ep.overdue')
        ->from('#__elg_ergon_personnel_salaries ps')
        ->innerJoin('#__elg_ergon_projectstates_implementation im on im.id = ps.idImplementation')
        ->innerJoin('#__elg_ergon_externalpartners ep on ep.id = ps.idExternalPartner')
        ->where('implementationDate between ' . $db->quote($weekStart->format('Y-m-d 00:00:00')) . ' and  ' . $db->quote($weekEnd->format('Y-m-d 23:59:59')))
        ->group('ep.id, ep.externalPartner, date(implementationDate), payday, insurance, ep.overdue');
    //    echo $query -> dump();
        $data->salaries = $db->loadObjectList();
        $week = array();
        $week[] = $weekStart->format('Y-m-d');
        for($i=1; $i<7; $i++) {
            $week[] = $weekStart->modify('+ 1 day')->format('Y-m-d'); // date('Y-m-d', strtotime(" +" . $i . " days ", strtotime( $sWeek) ));
        }   
        $data->week = $week;       
        $state->set('data', $data);
        return $state;  
    }
}
