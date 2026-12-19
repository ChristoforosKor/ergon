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


class ElgergonModelHistory extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data= new stdClass();
        
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $data->comments = dataUtils::getHistoryComments($this->db, $state->get('id'));
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('id', 0));
        $state->set('data', $data);
        return $state;
    }
}
?>