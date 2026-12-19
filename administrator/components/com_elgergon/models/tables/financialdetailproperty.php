<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for external partners
 *
 * @author e-logism
 */
            
class JTableFinancialDetailProperty extends JTable {
    var $id = null;
    var $financial_detail_property = null;
    var $financial_detail_id = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_financial_detail_property', 'id', $db );
    } 
}

