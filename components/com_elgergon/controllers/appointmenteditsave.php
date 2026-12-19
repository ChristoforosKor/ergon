<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  * @version 1.0
  * 
  */
class ElgergonControllerAppointmentEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            $isNotReallyInterest = $this->input->getInt('isNotReallyInterest', 0);
            if($isNotReallyInterest == 0) {
                $isReallyInterest = 1;
            }
            elseif($isNotReallyInterest == 2)
            {
                $isReallyInterest = 2;
            }
            else
            {
                $isReallyInterest = 0;
            }
            $this->input->set('isReallyInterest', $isReallyInterest);
            $this->submitedValues = array(
            
            'idProjectProjectState'=> array('INT', 0, array(), 'projectsstates'),
            'stateDate'=> array('STRING', '', array('trim'), 'projectsstates'),
            'stateComments'=> array('STRING', '', array('trim'), 'projectsstates'),
            'isReallyInterest'=> array('INT', 0, array(), 'projectsstates'),    
            'appointmentTime'=> array('STRING', '', array('upper', 'nowhitespace'), 'projectsstates'),
            'idProject'=> array('INT', 0, array(), 'projectsstates'),
            'idProjectStep'=> array('INT', 0, array(), 'projectsstates'),
            'idProjectStepState'=> array('INT', 0, array(), 'projectsstates'),
            'idProjectState'=> array('INT', 0, array(), 'projectsstates'),
            'isSimpleDeliver'=> array('BOOLEAN', 0, array(), 'projectsstates'),     
            'edit'=> array('INT', 0, array(), 'projectsstates'),     
                
            'callDate'=> array('STRING', '', array(), 'calls'),
            'callNumber'=> array('INT', 0, array(), 'calls'),
            'calldDuration'=> array('INT', 0, array(), 'calls'),
            'idSalesMan' => array('INT', 0, array(), 'projects')
            
        );
      
        jFactory::getSession() -> set('idSalesMan', null, "com_elgergon.appointmenteditsave");
    }
    
    protected function setRedirect()
    {
        
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') , false);
        }
        else {

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=project&id=' . $state->get('idProject') . '#projectSteps', false);
        }
    }
}
?>
