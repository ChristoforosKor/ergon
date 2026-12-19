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
            
class TableDataLampDetail extends JTableDataTechnician {
    var $id = null;
    var $idProjectStateLamp = null;
    var $areaSection = null;
    var $oldLamp = null;
    var $idNewLamp = null;
    var $hoursPerDay = null;
    var $daysPerYear = null;
    var $oldWatt = null;
    var $newWatt = null;
    var $lampBase = null;
       
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_lamp_detail', 'id', $db );
    }
}
