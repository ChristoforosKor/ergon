<?php

/**
 * e-logism's ergon
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Projects Private messages.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPMProject extends JModelDatabase
{ 
    
    function getState() 
    {
        
        $state = parent::getState();
        $id =  $state -> get('id');
        $state -> set ('data',
            [
                'pmConversation' =>  $this -> getMessageData( $this -> getDb(), $id ), 
                'id' => $id,
                'pm_connection_type_id' => $state -> get('pm_connection_type_id', 1)
            ]
        );
        $this -> makeRead($this -> getDb(), $id );
        return $state;
    }
    
    private function getMessageData($db, $idProject)
    {
        return $db -> setQuery("select pm.send_date, us.name as sender, ur.name as recipients,  pm.subject, pmb.body, c.pm_connection_type_id, c.connection_id
            from #__elg_pm pm
            inner join #__elg_pm_body pmb on pm.id = pmb.pm_id
            inner join #__elg_pm_reciever pmr on pm.id = pmr.pm_id
            inner join #__users ur on pmr.user_id = ur.id
            inner join #__users us on pm.user_id = us.id
            inner join #__elg_pm_connection c on pm.id = c.pm_id  and c.connection_id = $idProject order by send_date desc") -> loadAssocList();        
    }
    
    private function makeRead($db, $id) {
        $db -> setQuery("update #__elg_pm set is_read = 1 where id = $id")->execute();
    }
}