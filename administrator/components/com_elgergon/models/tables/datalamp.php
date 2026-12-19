<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
require_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/datatechnician.php';
/**
 * JTable class for gutter data
 *
 * @author e-logism
 */
            
class TableDataLamp extends JTableDataTechnician {
    var $id = null;
    var $idProjectState = null;
    var $areaSection = null;     
    var $wattCost = null;
    var $idPowerType = null;
    var $idPowerCompany = null;
    var $lampBase = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_lamp', 'id', $db );
    }
}
