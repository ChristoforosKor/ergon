<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'isavestep.php';
 /**
  * Father class for all classes that saves steps.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class SaveStepState { 
    private static $notificationTable = null;
    
    protected static function getNotificationTable()
    {
        if(self::$notificationTable == null)
        {
            self::$notificationTable = JTable::getInstance('Notification');
        }
        return self::$notificationTable;
    }   
}
?>