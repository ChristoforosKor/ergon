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
class ElgergonModelMunicipalities extends JModelDatabase{ 
    function getState() {
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $idCounty = parent::getState()->get('idCounty',0);
        $query->select('id, idCounty,municipality')->from('#__elg_geo_municipalities');
        if($idCounty >0){
            $query->where('idCounty=' . $idCounty);
        }
        
        
        
      // $dbg = $query->dump();
//        echo $dbg; exit();
        $db->setQuery($query);
        return $db->loadObjectList();      
        
    }
}
?>