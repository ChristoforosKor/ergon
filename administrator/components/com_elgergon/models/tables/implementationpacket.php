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
            
class JTableImplementationPacket extends JTable {
    
    var $idPacket = null;
    var $idImplementation = null;
    var $vechile = null;
    var $departure= null;
    var $idMoveType = null;
    var $idInvoiceType = null;
    var $kefkod = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstate_implementation_packet', 'idPacket', $db );
    } 
}