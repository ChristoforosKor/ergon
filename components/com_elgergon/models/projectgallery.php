<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Floor elevation data model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */



class ElgergonModelProjectGallery extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
		$db = $this->getDb();
		$query = $db->getQuery(true);
		$db->setQuery($query);
		$query->select('ph.idProjectState, ps.stateDate, pst.projectStep, ph.idPhotoType,ph.id, ph.photoExt,ph.photoLegend, ph.photoComments, ph.photoFolder')
		->from('#__elg_ergon_projectstates_photos ph')
		->innerJoin('#__elg_ergon_projects_projectsstates ps on ph.idProjectState = ps.id and idProject = ' . $state->get('id'))
		->innerJoin('#__elg_ergon_projectsteps pst on ps.idProjectStep =pst.id')
		->order('stateDate');
		$data->gallery = $db->loadObjectList();
		$data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('id'));
        $state->set('data', $data);
        return $state;
    }
}