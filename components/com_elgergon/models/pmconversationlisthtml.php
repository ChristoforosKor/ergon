<?php

/**
 * e-logism's ergon
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Projects Private messages with out project connection.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPMConversationListHTML extends JModelDatabase
{ 
    function getState() 
    {
        $state = parent::getState();
        $state -> set ('forms',
                ['conversationlist' =>  JForm::getInstance('conversationlist', JPATH_COMPONENT_ADMINISTRATOR . '/models/forms/pmconversationlist.xml') ]
        );
        
        return $state;
    }   
}