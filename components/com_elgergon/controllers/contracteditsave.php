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
class ElgergonControllerContractEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'contract'),
            'idProjectState'=> array('INT', 0, array(), 'contract'),
            //'contractTitle'=> array('STRING', '', array(), 'proposal'),
            'idStep'=>array('INT', 0, array(), 'contract'),
            'comments'=> array('STRING', '', array(), 'contract')
        );
        parent::__construct($input, $app);
        $this->basicData['contractFile'] = $this->getInput()->files->get('contractFile',null);
        $this->basicData['warrantyFile'] = $this->getInput()->files->get('warrantyFile',null);
      
    }
    
    protected function setRedirect()
    {
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') . '&idProject=' . $state->get('idProject') . '&idStep=' . $state->get('idStep'), false);
        }
        else {
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=contracts&idProject=' . $state->get('idProject') . '&idStep=' . $state->get('idStep'), false);
           
        }
    }       

}
?>
