<?php

/**
 * e-logism's ergon
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Projects Private messages Item.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPM extends JModelDatabase
{ 
    
    function getState() 
    {
        
        $state = parent::getState();
        $id =  $state -> get('id');
        $state -> set ('data',
            [
                'pmConversation' =>  $this -> getMessageData( $this -> getDb(), $id ),
                'id' => $id,
                'pm_connection_type_id' => $state -> get('pm_connection_type_id', 2),
                'form' => JForm::getInstance('pmmessage', JPATH_ADMINISTRATOR . '/components/com_elgergon/models/forms/pmmessage.xml')
            ]            
        );
        $this -> makeRead($this -> getDb(), $id, JFactory::getUser() -> id );
        return $state;
    }
    
    private function getMessageData($db, $id)
    {
        
        $query = "select pm.id, gc.connection_id, pm.send_date, sender.name as sender, group_concat(rec.name) as recipients, pm.subject, pmb.body, pm.is_read
        from #__elg_pm_connection gc  
        inner join
        (select connection_id from #__elg_pm_connection pmc where pmc.pm_id = $id) pmc on gc.connection_id = pmc.connection_id
         inner join #__elg_pm pm on pm.id = gc.pm_id and pm.id <=$id
        inner join #__users as sender on pm.user_id = sender.id
        inner join #__elg_pm_reciever as rc on rc.pm_id = pm.id
        inner join #__users rec on rec.id = rc.user_id
        inner join #__elg_pm_body pmb on pm.id = pmb.pm_id
       
        group by pm.id, gc.connection_id, pm.send_date, sender.name, pm.subject, pmb.body
        order by pm.id desc";
        return $db -> setQuery($query) -> loadAssocList();            
    }
    
    private function makeRead($db, $id, $idUser) 
    {
        $data = $db -> setQuery("select pm_id from  #__elg_pm_reciever where user_id = $idUser and pm_id = $id") -> loadResult();
        if ($data != ''):
            $db -> setQuery("update #__elg_pm set is_read = 1 where id = $id")->execute();
        endif;
    }
}