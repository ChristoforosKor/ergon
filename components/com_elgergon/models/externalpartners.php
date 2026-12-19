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
class ElgergonModelExternalPartners extends JModelDatabase{ 
    function getState() {
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("id, ifNull(externalPartner,'') as name, idPartnerType")->from("#__elg_ergon_externalpartners")->where('idPartnerType=' . parent::getState()->get('idPartnerType'))->order("name" );
        $dbg = $query->dump();
        $db->setQuery($query);
        return $db->loadObjectList();            
     }
}
?>