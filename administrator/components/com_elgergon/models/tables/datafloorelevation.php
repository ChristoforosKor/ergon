<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
require_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/datatechnician.php';
/**
 * JTable class for  floor elevation data
 *
 * @author e-logism
 */
            
class TableDataFloorElevation  extends JTableDataTechnician {
    var $id = null;
    var $idProjectState = null;
    var $internaMeasures = null;
    var $internalMeanThick = null;
    var $interanlCM = null;
    var $externalMeanThick = null;
    var $exteranCM = null;
    var $totalProjectArea = null;
    var $totalProjectCM = null;
    var $antiVibrationMembrane = null;
    var $opticalArea = null;
    var $opticalHydraulic= null;
    var $pipeDigComments = null;
    var $isBalconySlopeEnough = null;
    var $balconySlopeComments = null;
    var $isTileClean = null;
    var $tileCleanComments = null;
    var $isCurrentWater = null;
  //  var $currentWaterComments = null;
    var $canNeighbourWater = null;
    var $neighbourWaterComments = null;
    var $canPressWashed = null;
   // var $pressWashedComments = null;
    var $canTow = null;
    var $towComments = null;
    var $needLicense = null;
  //  var $licenseCloseRoadComments = null;
    var $isInformCoverMarble = null;
    var $technicianComments = null;
    var $neighbourWater = null;
    var $waterSupplyNo = null;
 
 
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_floorelevation', 'id', $db );
    } 
}

?>
