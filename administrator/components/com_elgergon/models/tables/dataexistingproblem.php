<?php

require_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/datatechnician.php';
/**
 * JTable class for existing problem data
 *
 * @author e-logism
 */
            
class TableDataExistingProblem extends JTableDataTechnician {
    var $id = null;
    var $idProjectState = null;
    var $idExistingProblemAction = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_existingproblem', 'id', $db );
    } 
}

?>
