<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 
 
 /**
  * JTable class for  hypsometries data
  * @package e-logism.jomla.ergon.administrator.components.com_elgergon.model
  * @subpackage tables
  * @author Christoforos J. Korifidis
  */

class TableHypsometries extends JTable {
    var $id = null;
    var $idProjectState = null;
    var $idHypsometryType = null;
    var $length1 = null;
    var $length2 = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_hypsometries', 'id', $db );
    }
    
}

?>
