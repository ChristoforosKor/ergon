<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require 'datautils.php';
 /**
  * Sheetes model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */



class ElgergonModelSheets extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select('s.id, s.idProject, s.idProjectState, /** s.idProposal, **/ sheet, /**proposalTitle, **/ comments')
                ->from('#__elg_ergon_projectstates_sheets s')
                //->innerJoin('#__elg_ergon_projectstates_proposals p on s.idProposal = p.id')
                ->where('s.idProjectState = ' . $state->get('idProjectState'));
        $db->setQuery($query);
       // echo $query->dump();
        $data->set1 = $db->loadObjectList();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $state->set('data', $data);
        return $state;
    }
}
?>