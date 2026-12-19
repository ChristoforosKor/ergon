<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves call's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage site
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerCallEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'calls'),
            'idProjectState'=> array('INT', 0, array(), 'calls'),
            'callNumber'=> array('STRING', '', array('nowhitespace'), 'calls'),
            'callDate'=> array('STRING', '', array(), 'calls'),
            'callDuration'=> array('INT', 0, array(), 'calls'),    
            'comments'=> array('STRING', '', array(), 'calls')
            
        );
      
        
    }
    
    protected function setRedirect()
    {
        
        $state= $this->model->getState();
        $errors = $state->get('errors');
        CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        $this->redirectUrl = JRoute::_($this->commonUrl .'&view=appointment&idProjectState=' .  $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&idStep=' . $this->basicData['idStep'] , false);
     
    }
}
?>
