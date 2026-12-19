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
  * Photos list model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPhotos extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select('id, idProjectState, photoLegend, photoComments,  photoExt ')
                ->from('#__elg_ergon_projectstates_photos ')
                ->where('idProjectState = ' . $state->get('idProjectState'));
        $db->setQuery($query);
        $data->set1 = $db->loadObjectList();
        $data->set2 = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $state->set('data', $data);
        return $state;
    }
}
?>