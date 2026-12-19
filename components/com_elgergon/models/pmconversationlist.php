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


class ElgErgonModelPMConversationList extends JModelDatabase
{ 
    function getState() 
    {
        
        $state = parent::getState();
        if ( $state -> get ('format') === 'html'):
            return $this -> getFilters( parent::getState() ); 
        else:
            require_once JPATH_COMPONENT_SITE . '/models/pmconversationlistdata.php';
            $className = 'ElgergonModelPMConversationListData';
            $model = new $className( parent:: getState() );
            return $model -> getState();
        endif;        
    }
    
    private function getFilters($state) 
    {
        $formC = JForm::getInstance('conversationlist', JPATH_COMPONENT_ADMINISTRATOR . '/models/forms/pmconversationlist.xml');
        $formC -> bind($state -> get('sendData'));
        $state -> set ('forms', ['conversationlist' => $formC ] );    
        return $state;
    }   
}