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
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelCall extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select('pc.id,' . $db->quoteName('name') . ', idProjectState, callNumber, callDate,  callDuration, comments ')
                ->from('#__elg_ergon_projectstates_calls pc')
                ->innerJoin('#__users u on pc.idUser = u.id')
                ->where('pc.id = ' . $state->get('id'));
        $db->setQuery($query);
        $dataO = $db->loadObject();
        $data->set1 = ($dataO == null ? DataUtils::getNullCall(): $dataO);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject', 0));
        $state->set('data', $data);
        return $state;
    }
}
?>