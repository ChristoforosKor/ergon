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
            
class TableBraces extends JTable {
    var $id = null;
    var $brace = null;
    var $language = null;
    var $ordering = null;
    
    
    function __construct($db) {
        $this->language = 'el-GR';
        $this->ordering = 1;
        parent::__construct( '#__elg_ergon_braces', 'id', $db );
        
        
    } 
}

?>
