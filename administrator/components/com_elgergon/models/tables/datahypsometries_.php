<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for  floor elevation data
 *
 * @author e-logism
 */
            
class TableDataHypsometries extends JTable {
    var $id = null;
    var $idProjectState = null;
    var $idHypsometryType = null;
    var $hypsometry = null;
    var $length1 = null;
    var $length2 = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_hypsometries', 'id', $db );
    } 
}

?>
