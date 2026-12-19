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

class JTableDataPower extends JTableDataTechnician {
    var $id = null;
    var $idProjectState = null;
    
    var $provider_id = null;
    var $voltage_id = null;
    var $contract_category_id = null;
   
    var $kwh_cost = null;
    var $power_cost = null;
    var $guarentee = null;
    var $has_rest = null;
    var $has_settlement = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_power', 'id', $db );
    }
}
