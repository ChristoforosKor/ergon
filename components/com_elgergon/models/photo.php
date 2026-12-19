<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Photo model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPhoto extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select('id, idProjectState, photoLegend, photoComments,  photoExt ')
                ->from('#__elg_ergon_projectstates_photos ')
                ->where('id = ' . $state->get('id'));
        $db->setQuery($query);
        $dataO = $db->loadObject();
        $data->data = ($dataO == null ? DataUtils::getNullPhoto(): $dataO);
        
        $state->set('data', $data);
        return $state;
    }
}
?>