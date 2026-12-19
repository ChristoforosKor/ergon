<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for projectsstates data
 *
 * @author e-logism
 */
            
class JTableProjects_ProjectsStates extends JTable {
    var $id = null;
    var $idProject = null;
    var $idProjectState = null;
    var $idProjectStepState = null;
    var $idProjectStep = null;
    var $idNextStep = null;
    var $stateDate = null;
    var $stateRecordedDate = null;
    var $stateComments = null;
    var $idFinancialProgramState = null;
    var $idUserResponsible = null;
    var $idUser = null;
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projects_projectsstates', 'id', $db );
      
            if(!is_numeric($this->id))  $this->stateRecordedDate = date('Y-m-d H:i:s');
        
    } 
}
