<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Gutter data model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/models/datautils.php';

class ElgergonModelDataExistingProblem extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
         $db->setQuery($query); 
        $query  ->select('d.id, idProjectState, existingProblemAction')
            ->from('#__elg_ergon_projectstates_data_existingproblem d')
            ->leftJoin(' #__elg_ergon_existingproblemaction epa on d.idExistingProblemAction = epa.id')
            ->where('idProjectState = ' . $state->get('idProjectState'));
        $idProjectState = $state->get('idProjectState');    
        
        $dataExistingProblem = $db->loadObject();
       
        $data->set1 = ($dataExistingProblem == null ? DataUtils::getNullDataExistingProblem(): $dataExistingProblem);
        $query->clear();
        
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $data->photos = DataUtils::getProjectStatePhotos($db, $query, $idProjectState);
        $state->set('data', $data);
        return $state;
    }
}
?>
