<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Dry asphaltic data model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */



class ElgergonModelDataDryAsphaltic extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $idProjectState = $state->get('idProjectState');
        $query->select('da.id, idProjectState, opticalArea, opticalThermal, hasPlacesMoistMeter, 
area, perimeter, dryHeight, totalArea, isAlreadyDry, needsAlreadyRip, needsAlreadyRipComments, 
areEnoughSlopes, areEnoughSlopesComments, isMoisture, isMoistureComments, areGuttersEnough, 
areGuttersEnoughComments, needsLeads, needsLeadsComments, needsBuildPerimetric, needBuildPerimetricComments, 
needsPlaster, needsPlasterComments, areObstacles, areObstaclesComments, areObstaclesInsulation, 
areObstaclesInsulationComments, areMetalsForCut, areMetalsForCutComments, arePillars, arePillarsComments, 
areSideBuildings, areSideBuildngsComments, needsDomaInsulation, needsDomaInsulationComments, domaHeight, idMediaLift, needsMechanicSupport, 
needsMechanicSupportComments, needsTileRip, needsTileRipComments, needsMarbleFill, needsMarbleFillComments, areMarbleLadders, areMarbleLaddersComments, 
buildingJoints, solarBoiler, airDuct, pillar, climatistic, antenna, badplaster, photovoltaic, chimney, metalbars, cables
, web, technicianComments, mediaLift, areEpoxic, waterSupplyNo, neighborName,
isWater, isNeighborWater, isCurrent, isGenericPhotos, roughplaster,
gutterType1, gutterType2, gutterType3, fs1.f as f1, fs2.f as f2, fs3.f as f3, gutterPC1, gutterPC2, gutterPC3,
mechanicSupportSize, buildPerimetricHeight, buildingMaterial, plasterMeters, pillarsMeters, marbleFillMeters, joinInsulation, areCables, canWash, isPhotoVoltPrediction
, at.appointmentType, da.appointmentDate ')
                ->from('#__elg_ergon_projectstates_data_dryasphaltic da')
                ->innerJoin('#__elg_ergon_medialift ml on da.idMediaLift = ml.id')
                 ->leftJoin('#__elg_ergon_buildingmaterials bm on da.idBuildPerimetricMaterial = bm.id')
                  ->leftjoin('#__elg_ergon_fs fs1 on da.gutterF1 = fs1.id')
                ->leftjoin('#__elg_ergon_fs fs2 on da.gutterF2 = fs2.id')
                ->leftjoin('#__elg_ergon_fs fs3 on da.gutterF3 = fs3.id')
                   ->leftJoin('#__elg_ergon_appointment_types at  on da.idAppointmentType = at.id')
            ->where('idProjectState = ' . $idProjectState);
      
        $db->setQuery($query);
        $set1 = $db->loadObject();
        $data->set1 = ($set1 == null? DataUtils::getNullDryAsphaltic(): $set1);
        
        $query->clear();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $data->photos = DataUtils::getProjectStatePhotos($db, $query, $idProjectState);
        $data->dataFooter = DataUtils::getDataFooterView($db, $idProjectState, '#__elg_ergon_projectstates_data_dryasphaltic');
        $state = DataUtils::getHypsometriesForProjectType($db, $idProjectState, $state);
        $state->set('data', $data);
        
        return $state;
    }
}
?>