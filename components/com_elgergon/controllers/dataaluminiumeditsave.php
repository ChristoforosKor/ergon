<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
  require JPATH_SITE .'/components/com_elgergon/controllers/datatechnicianeditsave.php';
 
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerDataAluminiumEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
           
            $techValues = [];
            $techValues ['id'] = ['INT', 0, [], 'dataaluminium'];
            $techValues ['idProjectState'] = ['INT', 0, [], 'dataaluminium'];
            $techValues ['technicianComments']= ['STRING', '', ['trim'], 'dataaluminium']; 
            $techValues ['idNextStep'] = ['INT', 0, [], 'projectsstates'];
            $techValues ['idProjectStepState'] = ['INT', 0, [], 'projectsstates'];
            $techValues ['stateComments' ] = ['STRING', '', ['trim'], 'projectsstates'];
            $techValues ['construction_year'] = ['INT', 0, [], 'datathermalcommon'];
            $techValues ['power_provider_id' ] = ['STRING', 0, [], 'datathermalcommon'];
            $techValues ['gaz_provider_id'] = ['STRING', 0, [], 'datathermalcommon'];
            $techValues ['heat_system_id'] = ['STRING', 0, [], 'datathermalcommon'];
            $techValues ['cooling_system_id'] = ['STRING', 0, [], 'datathermalcommon'];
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

            $this->redirectUrl = JRoute::_('?option=' . $this->basicData['option'] . '&view=project&id=' . $state->get('idProject'), false);
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=dataaluminium&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
?>
