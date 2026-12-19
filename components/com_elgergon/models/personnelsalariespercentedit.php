<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Calls model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgergonModelPersonnelSalariesPercentEdit extends JModelDatabase{ 
    
    function getState() {        
        return  $this -> getStateData ($this ->getDb(), parent::getState() );
    }
    
    private function getStateData($db, $state)
    {
       
        $state -> set('data',
            ['salariesPercentPay' => $db -> setQuery("select wp.work_date,  wp.amount, u.name, wp.project_id, replace(up.profile_value , '\"', '') as percent , jp.amount as baseFactor, po.paymentOption, wp.id, wp.fee
                from haedf_elg_work_payment wp 
                inner join haedf_users u on wp.user_id = u.id and wp.payment_date is null
                inner join haedf_user_profiles up on u.id = up.user_id and profile_key = 'userkelpno.percent' 
                inner join haedf_elg_work_payment_connection wc on wc.work_payment_id = wp.id
                inner join haedf_elg_ergon_projectstates_jobdeals_payments jp on  jp.id = wc.connection_id  and connection_type_id = 1
                inner join haedf_elg_ergon_paymentoptions po on jp.idPaymentOption = po.id order by u.name, project_id, work_date") -> loadAssocList() ]
         );
        return $state;
    }
}