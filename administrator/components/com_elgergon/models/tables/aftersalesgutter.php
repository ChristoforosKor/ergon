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
            
class JTableAfterSalesGutter extends JTable {
    var $id = null;
    var $isSiliconOk = null;
    var $isPolyourethanOk = null;
    var $isGradePlacedOk = null;
    var $isGutterCollectorOk = null;
    var $idSupportType = null;
    var $idSupportDistance = null;
    var $tileGutterDistance = null;
    var $isNotGradeInformed = null;
    var $isGutterChecked = null;
    var $isGutterCheckedOnCustomer = null;
    var $isOpticalImageOk = null;
    var $idGarbagePlace = null;
    var $isSignPlacedOk = null;
    var $idProjectState = null;
    
    function __construct($db) {        
        parent::__construct( '#__elg_ergon_aftersales_gutter', 'id', $db );       
    } 
}

?>
