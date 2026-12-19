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
class ElgergonControllerImplementationMaterialEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            
            'id'=> array('ARRAY', 0, array(), 'implementationmaterial'),
            'idImplementation'=> array('INT', 0, array(), 'implementationmaterial'),
           
            'idMaterial'=> array('ARRAY', array(), array(), 'implementationmaterial'),
            'quantity'=> array('ARRAY', array(), array(), 'implementationmaterial'),
            'idPacket'=> array('ARRAY', array(), array(), 'implementationmaterial')
           
            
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
        
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . $view . '&idProject=' . $state->get('idProject') . '&idProjectState=' . $state->get('idProjectState') , false);
        }
        else {
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=' . $view . '&idProjectState=' . $state->get('idProjectState') . '&idProject=' . $state->get('idProject'), false);
           
        }
    }       

}
?>
