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
            
class TableEnergyInspector extends JTable {
    var $id = null;
    var $idRegistry = null;
    var $inspectorName = null;
    var $inspectorAddress = null;
    var $inspectorPhone = null;
    var $inspectorEmail = null;
    var $licenceBuildings = null;
    var $licenceBoiler = null;
    var $licenceClima = null;
    var $isBasedHere = null;
    var $idCounty = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_energy_inspectors', 'id', $db );
    } 
}

?>
