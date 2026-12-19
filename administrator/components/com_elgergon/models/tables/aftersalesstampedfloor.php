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
            
class JTableAfterSalesStampedFloor extends JTable {
    var $id = null;
    var $idBeto = null;
    var $idGarbiloBeto = null;
    var $isShipmentPhotoOk = null;
    var $betonQuantity = null;
    var $fiberQuantity = null;
    var $dilution = null;
    var $tempereratureBeton = null;
    var $temperatureFinishing = null;
    var $moistureDuringFinish = null;
    var $timeBetweenWashAndFinish = null;
    var $idJointDimension = null;
    var $isSignPlaced = null;
    var $isOpticalVisual = null;
    var $idGarbagePlace = null;
    var $idProjectState = null;
    var $color = null;
    var $betonFactory = null;
    
    function __construct($db) {        
        parent::__construct( '#__elg_ergon_aftersales_stampedfloor', 'id', $db );       
    } 
}

?>
