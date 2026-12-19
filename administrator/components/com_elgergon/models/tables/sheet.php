<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for sheet data
 *
 * @author e-logism
 */
            
class TableSheet extends JTable {
    var $id = null;
    var $idProject = null;
    var $idProjectState = null;
    var $idProposal = null;
    var $sheet = null;
    var $sheetFile = null;
    var $comments = null;
    
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_sheets', 'id', $db );
    } 
}

?>
