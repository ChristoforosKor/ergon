<?php
/**
 * @copyright (c) 2015, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_SITE . '/components/com_elgergon/models/modelsavestep.php';
 /**
  * Data lamp save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataPowerEditSave extends ModelSaveStep
 { 
    function setState(JRegistry $state) {
       parent::setState($state);   
       DataUtils::setDataFooter($this->tables['datapower'], $this->data->datafooter);
      
       $res = $this->tables['datapower']->store();
      
       if(!$res) 
       {
           $state->set('errors', $this->tables['datapower']->getErrors());
           JLog::add('Error data lamp', JLog::INFO, 'importer');
       }
        $idProjectState = $this -> tables['datapower'] -> idProjectState;
        $this -> tables['projectsstates'] -> id = $idProjectState;            
        $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);     
          
    }
    
    
   
}