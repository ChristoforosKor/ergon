<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
require_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/datatechnician.php';
/**
 * JTable class for gutter data
 *
 * @author e-logism
 */
            
class JTablekoufomataOrder extends JTable {
        var $id =null;
        var $project_proposal_id =null;
        var $shutter_type_id =null;
        var $opening_type_id =null;
        var $isDroped =null;
        var $thincover_id =null;
        var $series_id =null;
        var $cover_type_id =null;
        var $quantity =null;
        var $place =null;
        var $color =null;
        var $dimensions =null; 
        var $cover_dimensions =null; 
        var $price =null;
   
    
    function __construct($db) {
        parent::__construct( '#__el_koufoma_order', 'id', $db );
    } 
}