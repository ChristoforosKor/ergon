<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
   require JPATH_SITE .'/components/com_elgergon/controllers/datatechnicianeditsave.php';
 
 /**
  * elgergon controller that saves dry asphaltic's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerDataPowerEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
          $techValues = array(
           
            'id'=> ['INT', 0, [], 'datapower'],
            'idProjectState' => ['INT', 0, [], 'datapower'],   
            'provider_id' => ['INT', 0 , [], 'datapower' ],
            'contract_category_id' => ['INT', 0 , [], 'datapower' ],
            'voltage_id' => ['INT', 0 , [], 'datapower' ],  
            'kwh_cost' => ['FLOAT', 0 , [], 'datapower' ],  
            'power_cost' => ['FLOAT', 0 , [], 'datapower' ],  
            'guarantee' => ['FLOAT', 0 , [], 'datapower' ],
            'has_rest' => ['BOOL', 0 , [], 'datapower' ],  
            'has_settlement' => ['BOOL', 0 , [], 'datapower' ],  
              

            'idProjectStepState' => ['INT', 0, [], 'projectsstates'],
            'stateComments' => ['STRING', '', [], 'projectsstates']
              
            
        );
     
          $this->submitedValues = array_merge($this->techDataCommon, $techValues);
    }
    
    protected function setRedirect()
    {
        
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectSate'] . '&typeview=' . str_replace('save', '', $this->basicData['controller']) , false);
        }
        else {

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datapower&&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
