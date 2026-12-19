<?php

/**
 * @copyright (C) 2013-2016, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
  
 /**
  * Calls model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgNotifier
{ 
    /**
     * Main class for sending notifictions
     * @param stdClass $data Data needed by the subclass that acually sends the notification.
     */
    
    private $data;
    
    public function __construct($data)
    {
        $this -> data = $data;
    }
    
    public function notify() 
    {
        if ( file_exists(JPATH_COMPONENT_SITE . '/models/notifier' . $this -> data -> idType . '.php') )
        {
           $IdNotifyType = $this -> data -> idType;
        }
        else 
        {
            $IdNotifyType = 16;
        }
        include_once JPATH_COMPONENT_SITE . '/models/notifier' . $IdNotifyType . '.php';
        $className = 'ElgNotifier' . $IdNotifyType;
        $class = new $className();
        $class -> notify( $this->data );
                
    }    
}