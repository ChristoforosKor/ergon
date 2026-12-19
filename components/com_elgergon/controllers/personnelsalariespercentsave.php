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
class ElgergonControllerPersonnelSalariesPercentSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            
            'paymentDate' => array('STRING', [], [], 'workpayment'),
            'amount' => array('ARRAY', [], [], 'workpayment'),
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
        $this->redirectUrl = JRoute::_($this->commonUrl .'&view=personnelsalariespercentedit' , false);
        
    }       

}
