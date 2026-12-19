<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Stamped flooer data model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/models/datautils.php';
class ElgergonModelDataStamped extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $idProjectState = $state->get('idProjectState');
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query  ->select('f.id, idProjectState, areaSM, meanThickHeight, concreteCM, moldMeters, opticalArea,
idFloorType, floorType, madeFromUs, concreteNotOver6,
concreteNotOver10,  concreteSideMoisture,
needsStraight, needsStraightComments, areObstaclesToCut, areObstaclesToCutComments,
doorObstacle, doorObstacleComments, naylonCover, naylonCoverComments, technicianComments,
madefromUs,ep.externalPartner, isWithPress, isNeedConcreteStraight, isCustomerInformed, isNaylonCoverInformed
,at.appointmentType, f.appointmentDate')
            ->from('#__elg_ergon_projectstates_data_stampedfloors f ')
            ->leftJoin('#__elg_ergon_floortypes ft on f.idFloorType = ft.id')
            ->leftJoin('#__elg_ergon_externalpartners ep on idExternalPartner = ep.id')
                   ->leftJoin('#__elg_ergon_appointment_types at  on f.idAppointmentType = at.id')
            ->where('idProjectState = ' . $idProjectState);
    
        $db->setQuery($query);
        $dataStamped = $db->loadObject();
        $data->set1 = ($dataStamped == null ? DataUtils::getNullDataStamped(): $dataStamped);
          $data -> thermalCommon = DataUtils::getThermalCommon( $db, $idProjectState );
        $state = DataUtils::getHypsometriesForProjectType($db, $idProjectState, $state);
        
        $query->clear();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $data->photos = DataUtils::getProjectStatePhotos($db, $query, $idProjectState);
        $data->dataFooter = DataUtils::getDataFooterView($db, $idProjectState, '#__elg_ergon_projectstates_data_stampedfloors');
     
        $state->set('data', $data);
        return $state;
    }
}
?>