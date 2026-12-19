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
            
class JTableMaterialProjectType extends JTable {
    var $id = null;
    var $idMaterial = null;
    var $idProjectType = null;
    
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_material_projecttype', 'id', $db );
    } 
}
