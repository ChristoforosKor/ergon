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


class ElgergonModelSendProposalSend extends JModelDatabase
{ 
    
    function setState(JRegistry $state) 
    {
       
        $sendData = $state -> get('sendData');
        $projectData = $this -> getProject($this -> getDb(), $sendData['proposal_id']);
        $this -> sendMessage($state, $projectData['proposalFile'], $this -> getSenderMail($this -> getDb(), $sendData['sender_mail_id'] ) );
        $state -> set('idProject', $projectData['idProject']);
        $state -> set ('idProjectState', $projectData['idProjectState']);
        JFactory::getApplication() ->enqueueMessage('Το μήνυμα απεστάλει επιτυχώς');
    }
    
    
    
    private function getProject($db, $idProposal) 
    {
        return $db -> setQuery("select ps.idProject, pr.idProjectState, proposalFile from #__elg_ergon_projectstates_proposals pr inner join #__elg_ergon_projects_projectsstates ps on pr.idProjectState = ps.id and pr.id = $idProposal") -> loadAssoc();
    }
    
    private function getSenderMail($db, $id)
    {
        return $db -> setQuery("select mail from #__elg_pmsystemmail where id = $id") -> loadResult();
    }
    
    private function sendMessage($state, $proposalFile, $senderMail )
    {
        $mailer = JFactory::getMailer();
        $sendData = $state -> get('sendData');
        $senderD = [$senderMail, 'ΚΡΙΜΑΤΟΓΛΟΥ Α.Ε'];
        $mailer -> setSender($senderD);
        $mailer -> setSubject($sendData['subject'] );
        $mailer -> setBody( nl2br($sendData['body'])  );
        $mailer -> isHTML (true);
        $mailer -> addRecipient( $sendData['email'] );
        $mailer->addAttachment( JPATH_SITE . "/$proposalFile");
        $mailer -> Send();
    }
    
}