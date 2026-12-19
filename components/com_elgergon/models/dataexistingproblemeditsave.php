<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 require_once JPATH_SITE . '/components/com_elgergon/models/modelsavestep.php';
 /**
  * Project save model.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataExistingProblemEditSave extends ModelSaveStep 
 { 
    function setState(JRegistry $state) {
       parent::setState($state);   
       
       
       $res = $this->tables['dataexistingproblem']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['dataexistingproblem']->getErrors(), $state);
       }
       else
       {
           $this->tables['projectsstates']->id = $this->tables['dataexistingproblem']->idProjectState;
           if($this->tables['dataexistingproblem']->idExistingProblemAction == 3)
           {
               $this->tables['projectsstates']->idProjectStepState = 2;
           }
           else {
               $this->tables['projectsstates']->idProjectStepState = 3;
               $this->tables['projectsstates']->idProjectState = 15;
           }
           $this->tables['projectsstates']->store();
       }
       
    }
}
?>