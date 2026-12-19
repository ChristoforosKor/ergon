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
            
class JTableProposalSystem extends JTable {
    var $id = null;
    var $category_id = null;
    var $igluet = null;
    var $thermal_insulation = null;
    var $basic_layer = null;
    var $coating = null;
    var $L = null;
    var $lambda = null;
   
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_proposal_system', 'id', $db );
    } 
}