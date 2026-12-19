<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for materials
 *
 * @author e-logism
 */
            
class JTableMaterial extends JTable {
    var $id = null;
    var $idProjectType = null;
    var $code = null;
    var $advance = null;
    var $material = null;
    var $language = null;
    var $idUnit = null;
    var $unitprice = null;
    var $unitPriceBuy = null;
    
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_material', 'id', $db );
    } 
}