<?php
/**
 * @author e-logism http://www.e-logism.gr
 **/
require_once JPATH_ADMINISTRATOR . '/components/com_elgergon/models/tables/elg.php';
/**
 * JTable class for private messages header
 */
            
class JTablePMReciever extends JTableELG 
{
    var $user_id = null;
    var $pm_id = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_pm_reciever', ['user_id', 'pm_id'], $db );
    } 
}
