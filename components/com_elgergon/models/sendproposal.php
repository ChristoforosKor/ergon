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


class ElgergonModelSendProposal extends JModelDatabase
{ 
    
    function getState() 
    {
        $state = parent::getState();
        $idProposal = $state -> get('id');
        $db = $this -> getDb();
        $message = $this -> getMessageData($this -> getDb(), $idProposal );
        $form = JForm::getInstance('proposalmessage', JPATH_ADMINISTRATOR . '/components/com_elgergon/models/forms/proposalmessage.xml');
        $form -> setValue('email', null, $message['email']);
        $form -> setValue('subject', null, 'Μελέτη έργου από ΚΡΙΜΑΤΟΓΛΟΥ Α.Ε.');
        $form -> setValue('proposal_id', null, $idProposal);
        $form -> setValue('body', null, "Αγαπητέ/η κε/κα " . $message['firstname'] . " " . $message['surname'] . ",\nΣυνημμένη θα βρείτε μελέτη από την εταιρεία Κριμάτογλου, σχετική με το έργο που μας έχετε αναθέσει.\nΜε εκτίμηση η ομάδα της Κριμάτογλου Α.Ε.");
        $state -> set ('forms',['message' => $form]);  
        $state -> set ('data', ['dataProjectHead' => DataUtils::getProjectHead($db, $db -> getQuery(true), $message['idProject'])]);
        return $state;
    }
    
    private function getMessageData($db, $idProposal)
    {
        
        $query = "select pr.proposalFile, pr.proposalTitle, c.email, c.firstname, c.surname, ps.idProject
            from #__elg_ergon_projectstates_proposals pr
            inner join #__elg_ergon_projects_projectsstates ps on pr.idProjectState = ps.id and pr.id = $idProposal
            inner join #__elg_ergon_projects p on ps.idProject = p.id
            inner join #__elg_ergon_customers c on p.idCustomer = c.id";
        return $db -> setQuery($query) -> loadAssoc();            
    }
}