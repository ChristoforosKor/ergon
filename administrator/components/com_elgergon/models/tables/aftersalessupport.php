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
            
class JTableAfterSalesSupport extends JTable {
    var $id = null;
    var $isSurfaceOk = null;
    var $isBondageMembraneOk = null;
    var $isBondageMembraneColorOk = null;
    var $isBondageMembraneGutterOk = null;
    var $isBondageMembraneAirOk = null;
    var $isBondageMembraneOverhungOk = null;
    var $isPilarOk = null;
    var $isGutterEntranceOk = null;
    var $isThermalVisualOk = null;
    var $isSignPlaced = null;
    var $isMastichOk = null;
    var $idGarbagePlace = null;
    var $idProjectState = null;
    
    
    function __construct($db) {        
        parent::__construct( '#__elg_ergon_aftersales_support', 'id', $db );       
    } 
}

?>
