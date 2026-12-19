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
class ElgergonControllerPersonnelSalariesEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            
            'paymentDate'=> array('STRING', 0, array(), 'personnelsalaries'),
            'idProject'=> array('ARRAY', 0, array(), 'personnelsalaries'),
            'idImplementation'=> array('ARRAY', array(), array(), 'personnelsalaries'),
            'idProjectState'=> array('ARRAY', array(), array(), 'personnelsalaries'),
            'idPersonnel'=> array('ARRAY', array(), array(), 'personnelsalaries'),
            'dayFraction'=> array('ARRAY', array(), array(), 'personnelsalaries'),
            'overHour'=> array('ARRAY', array(), array(), 'personnelsalaries'),
            'dayPayment'=> array('ARRAY', array(), array(), 'personnelsalaries'),
            'overduePayment'=> array('ARRAY', array(), array(), 'personnelsalaries'),
            'insurancePayment'=> array('ARRAY', array(), array(), 'personnelsalaries'),
        );
        parent::__construct($input, $app);
        
      
    }
    
    protected function setRedirect()
    {
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
         $ret = $this->input->getString('ret','');
        if ($ret != '')
        {
            $view = $ret;
        }
        else
        {
            $view = 'implementation';
        }
        $this->redirectUrl = JRoute::_($this->commonUrl .'&view=personnelsalariesedit' , false);
        
    }       

}
?>
