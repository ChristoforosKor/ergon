<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave2.php';
 require JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Stamped Floor edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelAfterSalesEditSave extends ModelSave2{ 
    protected $tableName;  
    function setState(JRegistry $state) {
        parent::setState($state);   
        
        if($this->tables[$this->tableName]->id == 0 ) {
            $projectstate = JTable::getInstance('projectsstates', 'Table');
            $projectstate->load($state->get('idProjectState',0 ));
            $projectstate->idProjectStepState = 2;
            $projectstate->store();
           // DataUtils::makeWarranty($this->getDb(), $projectstate->idProject, 15);
            /**
            $projectstate->id = null;
            
            $projectstate->idProjectState = 13;
            $projectstate->idProjectStepState = 1;
            $projectstate->idProjectStep = 12;
            $projectstate->stateRecordedDate = date('Y-m-d');
            $projectstate->stateDate = $projectstate->stateRecordedDate;
            $projectstate->stateComments = '';
            $projectstate->store();
            $this->tables[$this->tableName]->id = null;
             * 
             */
        }
        $this->tables[$this->tableName]->store();
    }
    
   
}
?>