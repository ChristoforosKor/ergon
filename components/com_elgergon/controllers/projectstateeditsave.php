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
class ElgergonControllerProjectStateEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            $session = JFactory::getSession();
            $session->set('isNotReallyInterest', null, 'com_elgergon.projectstateeditsave');
            $this->submitedValues = array(
            
            'id'=> array('INT', 0, array(), 'projectsstates'),
            'stateDate'=> array('STRING', '', array('trim'), 'projectsstates'),
            'stateComments'=> array('STRING', '', array('trim'), 'projectsstates'),
            
            'appointmentTime'=> array('STRING', '', array('upper', 'nowhitespace'), 'projectsstates'),
            'idProject'=> array('INT', 0, array(), 'projectsstates'),
            'idProjectStep'=> array('INT', 0, array(), 'projectsstates'),
            'idProjectState'=> array('INT', 0, array(), 'projectsstates'),
            'idProjectStepState'=>array('INT', 0, array(), 'projectsstates'),
            'isSimpleDeliver'=> array('BOOLEAN', 0, array(), 'projectsstates'),     
            'isNotReallyInterest'=>array('INT', 0, array(), 'action'),
         
                
            'callDate'=> array('STRING', '', array(), 'calls'),
            'callNumber'=> array('INT', 0, array(), 'calls'),
            'calldDuration'=> array('INT', 0, array(), 'calls'),
            'idSalesMan' => array('INT', 0, array(), 'projects')
            
        );
      
     
    }
    
    protected function setRedirect()
    {
        
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id'), false);
        }
        else {
            if($state->idProjectStep == 47)
            {
                  $this->redirectUrl = JRoute::_($this->commonUrl . '&view=proposals&idProject=' . $state->get('idProject')  . '&idProjectState=' . $state->get('idProjectState') . '&idStep=47', false);
            }
            else
            {
                $this->redirectUrl = JRoute::_($this->commonUrl . '&view=project&id=' . $state->get('idProject')  . '#projectSteps', false);
            }
            
        }
    }
}
?>
