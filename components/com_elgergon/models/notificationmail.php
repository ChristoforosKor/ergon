<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require 'datautils.php';
 /**
  * Notification mail 
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgergonModelNotificationMail extends JModelDatabase{ 
    function getState() {
        $data = new stdClass();
        $idUser = JFactory::getUser()->id;
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("id, idDelivery, idUser, email")
         ->from("#__elg_ergon_notification_delivery_mail ")
         ->where("idDelivery = " .$state->get('id', 0) . ' and idUser = ' .$idUser);
        $db->setQuery($query); 
        
        $item = $db->loadObject();
        $data->email = ($item == null? DataUtils::getNullEmail(): $item);
        $state->set('data', $data);      
        return $state;
    }
}
?>