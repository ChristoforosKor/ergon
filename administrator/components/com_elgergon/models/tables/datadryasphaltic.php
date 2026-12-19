<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
require_once JPATH_ADMINISTRATOR . '/components/com_elgergon/models/tables/datatechnician.php';
/**
 * JTable class for  floor elevation data
 *
 * @author e-logism
 */
            
class TableDataDryAsphaltic extends JTableDataTechnician {
var $id=null;
var $idProjectState=null;
var $opticalArea=null;
var $opticalThermal=null;
var $hasPlacesMoistMeter=null;
var $area=null;
var $perimeter=null;
var $dryHeight=null;
var $totalArea=null;
var $isAlreadyDry=null;
var $needsAlreayRip=null;
var $needsAlreadyRipComments=null;
var $areEnoughSlopes=null;
var $areEnoughSlopesComments=null;
var $isMoisture=null;
var $isMoistureComments=null;
var $areGuttersEnough=null;
var $areGuttersEnoughComments=null;
var $needsLeads=null;
var $needsLeadsComments=null;
var $needsBuildPerimetric=null;
var $needBuildPerimetricComments=null;
var $needsPlaster=null;
var $needsPlasterComments=null;
var $areObstacles=null;
var $areObstaclesComments=null;
var $areObstaclesInsulation=null;
var $areObstaclesInsulationComments=null;
var $areMetalsForCut=null;
var $areMetalsForCutComments=null;
var $arePillars=null;
var $arePillarsComments=null;
var $areSideBuildings=null;
var $areSideBuildngsComments=null;
var $needsDomaInsulation=null;
var $needsDomaInsulationComments=null;
var $domaHeight=null;
var $idMediaLift=null;
var $needsMechanicSupport=null;
var $needsMechanicSupportComments=null;
var $needsTileRip=null;
var $needsTileRipComments=null;
var $needsMarbleFill=null;
var $needsMarbleFillComments=null;
var $areMarbleLadders=null;
var $areMarbleLaddersComments=null;
var $buildingJoints=null;
var $solarBoiler=null;
var $airDuct=null;
var $pillar=null;
var $climatistic=null;
var $antenna=null;
var $badplaster=null;
var $photovoltaic=null;
var $chimney=null;
var $metalbars=null;
var $cables=null;
var $web=null;

var $idBuildPerimetricMaterial = null;
 
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_dryasphaltic', 'id', $db );
    } 
}

?>
