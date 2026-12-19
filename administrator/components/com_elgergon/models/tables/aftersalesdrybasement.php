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
            
class JTableAfterSalesDryBasement extends JTable {
    var $id = null;
    var $isJettingOk = null;
    var $isHairPinsRemoved = null;
    var $isAntiCorrosionExists = null;
    var $sideMethod = null;
    var $isArmodiakopiComleted = null;
    var $isDrainageCompleted = null;
    var $isSupportStandrd = null;
    var $supportType = null;
    var $isOpticalVisualOk = null;
    var $isSignPlacedOk = null;
    var $idGarbagePlace = null;
    var $idProjectState = null;
    
    
    function __construct($db) {        
        parent::__construct( '#__elg_ergon_aftersales_drybasement', 'id', $db );       
    } 
}

?>
