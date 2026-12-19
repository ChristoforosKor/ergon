<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require 'datautils.php';
 /**
  * Calls model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgergonModelNotification extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("messageBody")->from("#__elg_ergon_notification_delivery_mail")
                ->where('idUser=' . $state->get('idUser') . ' and idNotification=' . $state->get('idNotification'));
       
        $db->setQuery($query);
        // echo $query->dump();
        $state->set('data', $db->loadObject());
        return $state;
     }
}
?>