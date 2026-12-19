<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves photos.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerPersonnelSalaryEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'personnelsalaries'),
            'paymentDate'=> array('STRING', 0, array(), 'personnelsalaries'),
            'idProject'=> array('INT', 0, array(), 'personnelsalaries'),
            'idImplementation'=> array('INT', 0, array(), 'personnelsalaries'),
            'idProjectState'=> array('INT', 0, array(), 'personnelsalaries'),
            'idExteranlPartner'=> array('INT', 0, array(), 'personnelsalaries'),
            'dayCost'=> array('FLOAT', '', array(), 'personnelsalaries'),
            'overPay'=> array('FLOAT', 0, array(), 'personnelsalaries'),
            
        );
        parent::__construct($input, $app);
        
      
    }
    
    protected function setRedirect()
    {
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        
        
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=personnelsalaredit&id=' . $this->basicData['id'] , false);
        }
        else {
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=personnelsalaries', false);
           
        }
    }       

}
?>
