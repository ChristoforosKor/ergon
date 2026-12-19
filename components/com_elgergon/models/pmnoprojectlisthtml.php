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


class ElgergonModelPMNoProjectListHTML extends JModelDatabase
{ 
    function getState() 
    {
        $state = parent::getState();
        $state -> set ('forms',
                ['noprojectlist' =>  JForm::getInstance('pmnoprojectlist', JPATH_COMPONENT_ADMINISTRATOR . '/models/forms/pmnoprojectlist.xml') ]
        );
        
        return $state;
    }   
}