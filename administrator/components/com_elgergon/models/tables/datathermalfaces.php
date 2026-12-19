<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
require_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/datatechnician.php';
/**
 * JTable class for  thermal face data
 *
 * @author e-logism
 */
            
class TableDataThermalFaces extends JTableDataTechnician {
    var $id = null;
    var $idProjectState = null;
    var $idPadAbility = null;
    var $idFixationMethod = null;
    var $opticalArea = null;
    var $opticalThermal = null;
    var $area = null;
    var $frameSeries = null;
    var $frameThick = null;
    var $frameMeters = null;
    var $areaClearMeters = null;
    var $cornerStuff = null;
    var $skoties = null;
    var $kornizes = null;
    
    var $boxespipes = null;
    var $dryzone = null;
    var $startdryzone = null;
    var $idSlopeDirection = null;
    var $balconyWorks = null;
    var $areMostMarbles = null;
    var $isCustomerInformed = null;
    var $isSidePlasterGood = null;
    var $isVerticalGood = null;
    var $needsScaffold = null;
    var $scaffoldMeters = null;
    var $isCustomerInformed2 = null;
    var $isCustomerInformed3 = null;
    var $isCustomerInformed4 = null;
    var $technicianComments = null;
    var $idFrameType = null;
    var $runningSupport = null;
    var $idFillType = null;
    var $isBalconyWorksNeeded = null;
    var $isFaultFramePlaced = null;
    var $idSatisfactionRank = null;
    var $idSidePlasterCondition = null;
    var $isPlasteForRip = null;
    var $idVerticalCondition = null;
    var $isExtraInsulationNeeded = null;
    var $idRollPlacementType = null;
    var $idHighestPlaceWork = null;
  
  
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_thermalfaces', 'id', $db );
    } 
}

?>
