<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
require_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/elg.php';
/**
 * JTable class for  thermal face data
 *
 * @author e-logism
 */
            
class JTableDataThermalCommon extends JTableELG {
    var $projectstate_id = null;
    var $construction_year = null;
    var $power_provider_id = null;
    var $gaz_provider_id = null;
    var $heat_system_id = null;
    var $cooling_system_id = null;
   
  
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_thermal_common', 'projectstate_id', $db );
    } 
}
