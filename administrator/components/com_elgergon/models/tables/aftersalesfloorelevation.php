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
            
class JTableAfterSalesFloorElevation extends JTable {
    var $id = null;
    var $productionDate = null;
    var $idCarbobeton = null;
    var $isPerimetricFilmOk = null;
    var $isJointInternalOk = null;
    var $internalJointPlace = null;
    var $isJointExternalOk = null;
    var $extrnalJointPlace = null;
    var $isGutterCheckOk = null;
    var $isCustomerDryInformed = null;
    var $isOpticalImageOk = null;
    var $glueUsed = null;
    var $tileSizeAndQuality = null;
    var $idResin = null;
    var $timeBetweenBetonAndTiles = null;
    var $hasHydraulicPhotoDeliverd = null;
    var $isSignPlacedOk = null;
    var $idGarbagePlace = null;
    var $idProjectState = null;
    
    
    
    
    
    function __construct($db) {        
        parent::__construct( '#__elg_ergon_aftersales_floorelevation', 'id', $db );       
    } 
}

?>
