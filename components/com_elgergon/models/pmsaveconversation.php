<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 require JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Data dry asphaltic save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelPMSaveConversation extends JModelDatabase
 { 
    function setState(JRegistry $state) 
    {
        $user = JFactory::getUser();
        $sendData = $state -> get('sendData');
        $messageHead = $this ->storeMessageHead($user -> id, $sendData, 2);
        $recievers = $this ->storeRecievers( $messageHead -> id, $this -> getRecievers( $sendData['user_id'] ) );
        
        $this -> saveBody($messageHead -> id, $sendData['body']);
        $this -> storeConnection($sendData['pm_id'], $messageHead -> id, $sendData['pm_connection_type_id']);
        $this -> storeReply($this ->getDb(), $sendData['current_pm_id'], $messageHead -> id);
        $this -> sendMessage($user, $recievers, $sendData['subject'], $sendData['body'] );
    }
    
    private function storeMessageHead($sender, $sendData, $pm_type_id)
    {
        $table = JTable::getInstance('pm');
        $table -> pm_type_id = $pm_type_id;
        $table -> subject = $sendData['subject'] . ($sendData['pm_connection_type_id'] === 1 ? ' (' . $sendData['pm_id'] . ')': '');
        $table -> user_id = $sender;
        $table -> send_date = date('Y-m-d h:i:s');
        $table -> store();
        return $table;
    }
    
    private function storeRecievers( $message_id, $recievers )
    {
        $table = JTable::getInstance('pmreciever');
        foreach($recievers as $reciever):
            $table -> user_id = $reciever;
            $table -> pm_id = $message_id;
            $table -> insertWithUniqueKey();
        endforeach;
        return $recievers;
    }
   
    private function getRecievers($recievers)
    {
         return explode(',', $recievers);        
    }
    
//    private function getRecievers($db, $oldMessageId, $user_id)
//    {
//        $oldSender_id = $db -> setQuery("select user_id from #__elg_pm where id = $oldMessageId") -> loadResult();
//        if ($oldSender_id == $user_id):
//            return array_column($db -> setQuery("select user_id from #__elg_pm_reciever where pm_id = $oldMessageId order by pm_id desc") -> loadRowList(), 0);
//        else:
//            return [$oldSender_id];
//        endif;
//        
//        
//    }
    
    private function saveBody($message_id, $body)
    {         
        $table = JTable::getInstance('pmbody');
        $table -> pm_id = $message_id;
        $table -> body = $body;
        $table -> insertWithUniqueKey();
    }
   
    private function storeConnection($oldMessage_id, $newMessage_Id, $connection_type_id)
    {
        $table = JTable::getInstance('pmconnection');
        $table -> connection_id = $oldMessage_id;
        $table -> pm_connection_type_id = $connection_type_id;
        $table -> pm_id =  $newMessage_Id;
        $table -> insertWithUniqueKey();
    }
    
    private function storeReply($db, $message_id, $reply_id)
    {
        $table = JTable::getInstance('pmreply');
        $table -> message_id = $message_id;
        $table -> reply_id = $reply_id;
        $table -> insertWithUniqueKey();
    }
    
     private function sendMessage($sender, $recievers, $messageHead, $body)
    {
        $mailer = JFactory::getMailer();
        $senderD = [$sender -> email, $sender -> name];
        $mailer -> setSender($senderD);
        $mailer -> setSubject($messageHead -> subject );
        $mailer -> setBody($body);
        $mailer -> isHTML (true);
        foreach($recievers as $recipient):
            $mailer -> addRecipient( JFactory::getUser( $recipient) -> email );
        endforeach;
        unset($recipient);
        $mailer -> Send();
    }
}