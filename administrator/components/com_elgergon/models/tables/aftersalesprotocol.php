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
            
class JTableAfterSalesProtocol extends JTable {
    var $id = null;
    var $isEpoxydeNeed = null;
    var $idEpoxydPoint = null;
    var $isTubeNeedTaped = null;
    var $isTubeNeddTapedComment = null;
    var $idParapetPoint = null;
    var $isMastichTapNeed = null;
    var $idMastichPoint = null;
    var $isPointWaterCover = null;
    var $isProblemRoofMoliva = null;
    var $isAluminumGutterPlaced = null;
    var $isPointWaterLake = null;
    var $idBesidePoint = null;
    var $isDoubleMembrane = null;
    var $isCleanUpOk = null;
    var $isLadderCleaned = null;
    var $isOpticalVisualOk = null;
    var $isSignPlaced = null;
    var $isPillarPaintNeeded = null;
    var $idGarbagePlace = null;
    var $isSpogRemoved = null;
    var $idProjectState = null;
    
    function __construct($db) {        
        parent::__construct( '#__elg_ergon_aftersales_protocol', 'id', $db );       
    } 
}

?>
