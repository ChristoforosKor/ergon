<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for projects calls
 *
 * @author e-logism
 */
            
class JTableJobDeal extends JTable {
    var $id = null;
    var $idProjectState = null;
    var $idProject = null;
    var $advance = null;
    var $isNotSuccess = null;
    var $competitor = null;
    var $comments = null;
    var $initCost = null;
    var $discount = null;
    var $cost = null;
    var $costvat = null;
    var $idProposal = null;
    var $insuranceCost = null;
    var $kefcod = null;
    var $commission = null;
    var $extraFee = null;
    var $isExtraFeeSplitable = null;
    var $percentSalary = null;
    
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_jobdeals', 'id', $db );
    } 
}
