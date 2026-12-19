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
            
class JTablePaymentConnection extends JTableELG 
{
    var $payment_id = null;
    var $connection_id = null;
    var $connectionType_id = null;
    
    // type 1: installment
    
    function __construct($db) {
        parent::__construct( '#__elg_deal_payment_connection', ['id', 'connectoin_id', 'connection_type_id'], $db );
    } 
}
