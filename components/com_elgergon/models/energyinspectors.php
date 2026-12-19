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
class ElgergonModelEnergyInspectors extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("id, ifNull(idRegistry,'') as idRegistry, ifNull(inspectorName, '') as inspectorName,  ifNull(inspectorAddress, '') as inspectorAddress, ifNull(inspectorPhone, '') as inspectorPhone, ifNull(inspectorEmail,'') as inspectorEmail")->from("#__elg_energy_inspectors"); // ->where('idCounty=' . parent::getState()->get('idCounty'))->order("inspectorName" );
      //  $dbg = $query->dump();
        $db->setQuery($query);
        $state->set('data', $db->loadObjectList());
        return $state;
     }
}
?>