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
class ElgergonControllerImplementationCompleteEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            'isComplete'=>array('INT', 0, array(), 'implementationmaterial'),
            'idImplementation'=>array('INT', 0, array(), 'implementationmaterial'),
            'idProjectState'=>array('INT', 0, array(), 'projectsstates'),
            'idProject'=> array('INT', '', array(), 'projectsstates'),
            'stateDate'=> array('STRING', '', array(), 'projectsstates'),
            'returnmaterial'=> array('ARRAY', array(), array(), 'implementationmaterial'),
            'returnmaterialid'=> array('ARRAY', array(), array(), 'implementationmaterial'),
            'returnmaterialunitprice'=> array('ARRAY', array(), array(), 'implementationmaterial'),
            
            'idPersonnel'=>array('ARRAY', array(), array(), 'implementationpersonnel'),
            'payday'=>array('ARRAY', array(), array(), 'implementationpersonnel'),
            'idPersonnel'=>array('ARRAY', array(), array(), 'implementationpersonnel'),
            'idItem'=>array('ARRAY', array(), array(), 'implementationpersonnel'),
            'overdue'=> array('ARRAY', array(), array(), 'implementationpersonnel')
        );
        parent::__construct($input, $app);
        
      
    }
    
    protected function setRedirect()
    {
        $state= $this->model->getState();
        $errors = $state->get('errors');
        CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        
        $this->redirectUrl = JRoute::_($this->commonUrl . '&view=project&idProjectState=' . $state->get('idProjectState') . '&id=' . $state->get('idProject') . "#projectSteps", false);
        
       
    }       

}
?>
