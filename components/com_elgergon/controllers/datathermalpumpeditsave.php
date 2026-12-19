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
class ElgergonControllerDataThermalPumpEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
           
            $techValues = array(
                      
            'id'=> array('INT', 0, array(), 'datathermalpump'),
            'idProjectState'=> array('INT', 0, array(), 'datathermalpump'),
            'technicianComments'=> array('STRING', '', array('trim'), 'datathermalpump'),
            'price_id'=> array('STRING', '', '', 'datathermalpump'),
            'idNextStep'=>array('INT', 0, array(), 'projectsstates'),
            'idProjectStepState'=>array('INT', 0, array(), 'projectsstates'),         
            'stateComments'=> array('STRING', '', array('trim'), 'projectsstates')
                
              ,   'construction_year' => ['INT', 0, [], 'datathermalcommon']
              ,'power_provider_id' => ['STRING', 0, [], 'datathermalcommon']
               ,'gaz_provider_id' => ['STRING', 0, [], 'datathermalcommon']
               ,'heat_system_id' => ['STRING', 0, [], 'datathermalcommon']
               ,'cooling_system_id' => ['STRING', 0, [], 'datathermalcommon']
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
            $this->redirectUrl = JRoute::_('?option=' . $this->basicData['option'] . '&view=project&id=' . $state->get('idProject'), false);
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datathermalpump&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
