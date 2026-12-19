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



class ElgergonModelDataFloorElevation extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $idProjectState = $state->get('idProjectState');
        $query  ->select('fe.id, idProjectState, internalArea, externalArea, internalMeanThick,
internalCM, totalProjectArea, totalProjectCM, antiVibrationMebrane,
opticalArea, opticalHydraulic, pipeDig,
isBalconySlopeEnough, balconySlopeComments, isTileClean, isCurrentWater, 
canNeighbourWater,  canPressWashed,
 canTow, needLicenseCloseRoad, isInformCoverMarble, technicianComments,
neighbourWater, waterSupplyNo, at.appointmentType, fe.appointmentDate  ')
            ->from('#__elg_ergon_projectstates_data_floorelevation fe')
                ->leftJoin('#__elg_ergon_appointment_types at  on fe.idAppointmentType = at.id')
            ->where('idProjectState = ' . $idProjectState);
      //  echo $query->dump();
        $db->setQuery($query);
        $set1 = $db->loadObject();
        $data->set1 = ($set1 == null ? DataUtils::getNullFloorElevation(): $set1);
          $data -> thermalCommon = DataUtils::getThermalCommon( $db, $idProjectState );
        $data->set4 = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $data->photos = DataUtils::getProjectStatePhotos($db, $query, $idProjectState);
        $data->dataFooter = DataUtils::getDataFooterView($db, $idProjectState, '#__elg_ergon_projectstates_data_floorelevation');
        $hypsometries = CommonUtils::getObjectListGrouped(DataUtils::getHyspometriesList($db, $idProjectState ), "idHypsometryType");
       $state = DataUtils::getHypsometriesForProjectType($db, $idProjectState, $state);
        
        
        
        $state->set('data', $data);
        
        return $state;
    }
}
?>