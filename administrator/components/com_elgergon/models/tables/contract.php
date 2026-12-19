<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for propsals data
 *
 * @author e-logism
 */
            
class JTableContract extends JTable {
    var $id = null;
    var $idProject = null;
    var $idProjectState = null;
    var $contractFile = null;
    var $warrantyFile = null;
    
    var $supportDateStart = null;
    var $supportDateFinish = null;
    var $supportDateStudy = null;
    var $supportFileStudy = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_contract', 'id', $db );
    } 
}

?>
