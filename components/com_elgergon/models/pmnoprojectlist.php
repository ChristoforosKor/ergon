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


class ElgergonModelPMNoProjectList extends JModelDatabase
{ 
    
    function getState() 
    {
        
        $state = parent::getState();
        $format = $state -> get ('format');
        if(!file_exists(JPATH_COMPONENT_SITE . '/models/pmnoprojectlist' . $format . '.php')):
            $format = 'html';
        endif;
        require_once JPATH_COMPONENT_SITE . '/models/pmnoprojectlist' . $format . '.php';
        $className = 'ElgergonModelPMNoProjectList' . $format;
        $model = new $className($state);
        return $model -> getState();
    }
}