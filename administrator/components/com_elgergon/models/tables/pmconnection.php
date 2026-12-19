<?php
/**
 * @author e-logism http://www.e-logism.gr
 **/
require_once JPATH_ADMINISTRATOR . '/components/com_elgergon/models/tables/elg.php';
/**
 * JTable class for private messages header
 */
            
class JTablePMConnection extends JTableELG 
{
    var $connection_id = null;
    var $pm_connection_type_id = null;
    var $pm_id = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_pm_connection', ['connection_id', 'pm_connection_type_id', 'pm_id'], $db );
    } 
}
