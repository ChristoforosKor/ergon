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
            
class JTableImplementationMaterial extends JTable {
    var $id = null;
    var $idImplementation = null;
    var $idMaterial = null;
    var $quantity = null;
    var $unitPrice = null;
    var $cost = null;
    var $packetDate = null;
    var $idPacket = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_implementation_material', 'id', $db );
    } 
}

?>
