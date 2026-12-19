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
            
class TableImplementationPersonnel extends JTable {
    var $id = null;
    var $idImplementation = null;
    var $idPersonnel = null;
    var $idProjectRole = null;
    var $packetDate = null;
    var $idPacket = null;
    var $payday = null;
    var $overdue = null;
    
     
    function __construct($db) {
   
        parent::__construct( '#__elg_ergon_projectstates_implementation_personnel', 'id', $db );
    } 
}

?>
