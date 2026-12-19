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
            
class TablePersonnelSalaries extends JTable {
    var $id = null;
    var $idImplementation = null;
    var $idProjectState = null;
    var $idProject = null;
    var $idExternalPartner = null;
    var $paymentDate = null;
    var $paymentWeek = null;
    var $dayFraction = null;
    var $dayCost = null;
    var $overHour = null;
    var $overCost = null;
    var $insurance = null;
    var $amount = null;
    
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_personnel_salaries', 'id', $db );
    } 
}

?>
