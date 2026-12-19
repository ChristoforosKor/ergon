<?php
/**
 * @author e-logism http://www.e-logism.gr
 **/
require_once JPATH_ADMINISTRATOR . '/components/com_elgergon/models/tables/elg.php';

/**
 * JTable class for private messages body
 */
            
class JTablePMBody extends JTableELG 
{
    var $pm_id = null;
    var $body = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_pm_body', 'pm_id', $db );
    } 
}
