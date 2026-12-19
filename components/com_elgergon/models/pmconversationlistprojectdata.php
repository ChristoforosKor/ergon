<?php

/**
 * e-logism's ergon
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Projects Private messages with out project connection.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPMConversationListProjectData extends JModelDatabase
{ 
    function getState() 
    {
        $state = parent::getState();
        $sendData = $state -> get('sendData');        
//        if($sendData['receiver_id'] > 0 || $sendData['all'] == 1):
//            $user_id = $sendData['receiver_id'];
//        elseif
            
        if ( $sendData['all'] === 2 ):
            $sendData['receiver_id'] = JFactory::getUser() -> id ;
        endif;
//            $user_id = 0; //JFactory ::getUser() -> id;
//        endif;
        $data = $this -> getData( $this -> getDb(), $sendData);
        $state -> set ('data',['pmProject' => $data ] );
        return $state;
    }   
   
       
    protected function getData($db, $filters)
    {
        
        $query = "select pm.id, c.connection_id as project_id,pm.send_date, ur.name as recipient, us.name as sender,  pm.subject, pmb.body,  concat(cu.surname, ' ', cu.firstname, ' (', pr.id , ')') as project_id, c.connection_id, pm.is_read
            from #__elg_pm pm
            inner join #__elg_pm_body pmb on pm.id = pmb.pm_id " .  ($filters ['send_date_from'] != '' ? " and pm.send_date >= " . $db -> quote($filters ['send_date_from'])  : '') .  ($filters ['send_date_to'] != '' ? " and pm.send_date <= " . $db -> quote($filters ['send_date_to']. ' 23:59:59') : '') . ($filters['is_read'] == 1 || $filters['is_read'] == 0 ? ' and pm.is_read = ' . $filters['is_read'] : '') 
            . ' inner join #__elg_pm_reciever pmr on pm.id = pmr.pm_id '. ( $filters['receiver_id'] > 0 ? ' and pmr.user_id = ' .  $filters['receiver_id'] : '')
            . ' inner join #__users ur on pmr.user_id = ur.id '
            . ' inner join #__users us on pm.user_id = us.id ' . ( $filters ['sender_id'] > 0 ? ' and us.id = ' . $filters ['sender_id'] : '')
            . ' inner join #__elg_pm_connection c on pm.id = c.pm_id  and  c.pm_connection_type_id = 1 ' . ( $filters['project_id'] > 0 ? ' and c.connection_id = ' . $filters['project_id'] : '' )
            . ' inner join #__elg_ergon_projects pr on c.connection_id = pr.id'
            . ' inner join #__elg_ergon_customers cu on pr.idCustomer = cu.id'
            . ' order by send_date desc limit ' . $filters['offset'] . ', ' . ($filters['offset'] + $filters['limit']);
        return $db -> setQuery($query) -> loadAssocList();
    }
}