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
class ElgergonControllerImplementationPersonnelEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            
            //'id'=> array('INT', 0, array(), 'implementationpersonnel'),
            'idImplementation'=> array('INT', 0, array(), 'implementationpersonnel'),
            'idPersonnel'=> array('ARRAY', array(), array(), 'implementationpersonnel'),
            'payday'=> array('ARRAY', array(), array(), 'implementationpersonnel'),
            'idItem'=> array('ARRAY', array(), array(), 'implementationpersonnel'),
            'overdue'=> array('ARRAY', array(), array(), 'implementationpersonnel')
            
            
            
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
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . $view . '&idProject=' . $state->get('idProject') . '&idProjectState=' . $state->get('idProjectState') . '&shp=1' , false);
        }
        else {
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=' . $view . '&idProjectState=' . $state->get('idProjectState') . '&idProject=' . $state->get('idProject') . '&shp=1', false);
           
        }
    }       

}
?>
