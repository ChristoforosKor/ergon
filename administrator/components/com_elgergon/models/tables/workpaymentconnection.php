<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2016 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
include_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/elg.php';
/**
 * JTable class for projects payments connections
 *
 */
            
class JTableWorkPaymentConnection extends JTableELG 
{
    var $work_payment_id = null;
    var $connection_id = null;
    var $connection_type_id = null;
    
    // type 1: installment
    // type 2 : project
    function __construct($db) {
        parent::__construct( '#__elg_work_payment_connection', ['work_payment_id', 'connection_id', 'connection_type_id'], $db );
    } 
}
