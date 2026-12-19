<?php

    defined( '_JEXEC' ) or die( 'Restricted access' );
    jimport('joomla.filesystem.file');
 /**
  * Save proposal.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  */
 
 class ElgergonModelProposalSave extends JModelDatabase
 { 
    function setState(JRegistry $state) {
        
        $subData =  $state -> get('subData');
        $table = JTable::getInstance('proposal');
        $table -> bind($subData);
        
        $table -> store();
        $state -> set('idProposal', $table -> id);
        parent::setState($state);        
    }
}