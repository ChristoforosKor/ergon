<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for project's visits hours
 *
 * @author e-logism
 */
            
class TableVisitHours extends JTable {
    var $id = null;
    var $idProject = null;
    var $idDay = null;
    var $idHour = null;
    

    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_project_visithours', 'id', $db );
    } 
}

?>
