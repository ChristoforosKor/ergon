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


class ElgergonModelPMConversationListSendedData extends JModelDatabase
{ 
    function getState() 
    {
        $state = parent::getState();
        $user_id = JFactory ::getUser() -> id;
        $data = $this -> getData( $this -> getDb(), $state -> get('sendData'), $user_id );
        $state -> set ('data',['pmProject' => $data ] );
        return $state;
    }   
   
       
    protected function getData($db, $filters, $user_id)
    {
       
        $query = "select pm.id, pm.send_date, group_concat(ur.name) as recipient, us.name as sender,  pm.subject, pmb.body, c.pm_connection_type_id, c.connection_id, pm.is_read
                        from #__elg_pm pm
                        inner join #__elg_pm_body pmb on pm.id = pmb.pm_id  and pm.user_id = $user_id " .  ($filters ['send_date_from'] != '' ? " and pm.send_date >= " . $db -> quote($filters ['send_date_from'])  : '') .  ($filters ['send_date_to'] != '' ? " and pm.send_date <= " . $db -> quote($filters ['send_date_to']. ' 23:59:59') : '') . ($filters['is_read'] == 1 || $filters['is_read'] == 0 ? ' and pm.is_read = ' . $filters['is_read'] : '') 
                       . ' inner join #__elg_pm_reciever pmr on pm.id = pmr.pm_id  ' 
                       . ' inner join #__users ur on pmr.user_id = ur.id ' . ($filters ['receiver_id'] > 0 ? ' and ur.id = ' . $filters ['receiver_id'] : '' )
                       . ' inner join #__users us on pm.user_id = us.id '
                       . ' inner join #__elg_pm_connection c on pm.id = c.pm_id  and  c.pm_connection_type_id = 2  '
                       . ' group by pm.id, pm.send_date, us.name, pm.subject, pmb.body, c.pm_connection_type_id, c.connection_id, pm.is_read'
                       . ' order by send_date desc limit ' . $filters['offset'] . ', ' . ($filters['offset'] + $filters['limit']);
        return $db -> setQuery($query) -> loadAssocList();
    }
}