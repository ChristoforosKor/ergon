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
            
class JTableSettlement extends JTable {
    var $id = null;
    var $idDeal = null;
    var $amount = null;
    var $rate = null;
    var $sDate = null;
    var $idType = null;
     
    
    function __construct($db) {
        parent::__construct( '#__elg_deal_settlement', 'id', $db );
        $this -> idType = 1;
    } 
}
