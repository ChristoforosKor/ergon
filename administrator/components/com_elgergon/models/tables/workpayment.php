<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for projects payments
 *
 * @author e-logism
 */
            
class JTableWorkPayment extends JTable 
{
    var $id = null;
    var $work_date = null;
    var $payment_date = null;
    var $amount = null;
    var $user_id = null;
    var $project_id = null;
    var $percent = null;
    var $fee = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_work_payment', 'id', $db );
    } 
}
