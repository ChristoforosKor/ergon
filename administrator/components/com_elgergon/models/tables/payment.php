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
            
class JTablePayment extends JTable {
    var $id = null;
    var $idJobDeal = null;
    var $idPaymentType = null;
    var $idPaymentAttribute = null;
    var $idPaymentOption = null;
    var $idProjectState = null;
    var $idProject = null;
    var $paymentDate = null;
    var $expireDate = null;
    var $amount = null;
    var $comments = null;
    var $idProposal = null; 
    var $idSettlementInstallment = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_jobdeals_payments', 'id', $db );
    } 
}
