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
            
class JTableSettlementInstallment extends JTable {
    var $id = null;
    var $idSettlement = null;
    var $amount = null;
    var $interest = null;
    var $total = null;
    var $expireDate = null;
    var $rakeOff = null;
    var $idStatus = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_deal_settlement_installment', 'id', $db );
        $this -> idStatus = 0;
        $this -> rakeOff = 0;
    } 
}
