<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 
defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/models/modelsavestep2.php';

 /**
  * Job deal save model on fael.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelJobDealFailEditSave extends ModelSaveStep2
 { 
    function setState(JRegistry $state) {
        parent::setState($state);   
        $dt = DateTime::createFromFormat('d/m/Y H:i', $this->data->jobdeal->stateDate);
        $this->data->jobdeal->stateDate = $dt->format('Y-m-d');
        $res = $this->tables['jobdeal']->store();        
        $projectTable = JTable::getInstance('projects', 'Table');
        $projectStatesTable = JTable::getInstance('projectsstates', 'Table');
        $projectStatesTable->load($this->tables['jobdeal']->idProjectState);
        $projectTable->load($this->tables['jobdeal']->idProject);
        $projectsStatesTable->stateDate = $this->data->jobdeal->stateDate;
        $projectStatesTable->idProjectState = 11;
        $projectStatesTable->stateComments = $this->tables['jobdeal']->comments;
        $this->saveStep(7, $projectStatesTable, $state, $projectTable);
    }
}