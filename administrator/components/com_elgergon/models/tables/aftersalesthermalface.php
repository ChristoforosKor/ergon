<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for projects calls
 *
 * @author e-logism
 */
            
class JTableAfterSalesThermalFace extends JTable {
    var $id = null;
    var $idProjectState = null;
    var $areLambadesOk = null;
    var $isMarblePointDry = null;
    var $isCustomerRegulationInformed = null;
    var $isCustomerVatoInformed = null;
    var $isTubeAntennas = null;
    var $isMastichTapNeed = null;
    var $idMastichPoint = null;
    var $areDangareousPoint = null;
    var $isCleanUpOk = null;
    var $isThermalVisualOk = null;
    var $isOpticalVisualOk = null;
    var $isSignPlaced = null;
    var $idGarbagePlace = null;
    var $afComments = null;
    var $idCoverAreaMaterial = null;
    var $isFloorFillOk = null;
    var $isDryIfNeededOk = null;
    var $isLowerPolysterineOk = null;
    var $isVismataOk = null;
    var $gluekind = null;
    var $isEdgeOk = null;
    var $isEdgeRightMethodOk = null;
    var $idSystemType = null;
    var $colorcode = null;
    
    
    
    function __construct($db) {        
        parent::__construct( '#__elg_ergon_aftersales_thermalface', 'id', $db );       
    } 
}

?>
