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

class ElgergonModelDataEshop extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query  ->select('d.id, idProjectState, technicianComments, at.appointmentType, d.appointmentDate')
            ->from('#__elg_ergon_projectstates_data_eshop d')
            ->leftJoin('#__elg_ergon_appointment_types at  on d.idAppointmentType = at.id')
            ->where('idProjectState = ' . $state->get('idProjectState'));
        $idProjectState = $state->get('idProjectState');    
        $db -> setQuery($query);
        $data -> set1 = $db ->loadAssoc();
        
        $query->clear();
        
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
         $data->photos = DataUtils::getProjectStatePhotos($db, $query, $idProjectState);
        $data->dataFooter = DataUtils::getDataFooterView($db, $idProjectState, '#__elg_ergon_projectstates_data_eshop');
        //$state = DataUtils::getHypsometriesForProjectType($db, $idProjectState, $state);
        $state->set('data', $data);
        return $state;
    }
}
