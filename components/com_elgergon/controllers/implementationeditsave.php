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
class ElgergonControllerImplementationEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            'idProject'=>array('INT', 0, array(), 'projects_projectsstates'),
            'stateComments'=> array('STRING', '', array(), 'projects_projectsstates'),
            
            'idProjectState'=>array('INT', 0, array(), 'implementation'),
            'isComplete'=>array('INT', 0, array(), 'implementation'),
            'implementationDate'=> array('STRING', '', array(), 'implementation'),            
            
            'idImplementation'=> array('INT', 0, array(), 'implementationpacket'),
            'vechile'=>array('STRING','',array('nogreekaccent', 'nospaces', 'upper'), 'implementationpacket'),
            'departure'=>array('STRING','',array('nospaces'), 'implementationpacket'),
            'idPacket'=>array('INT', 0, array(), 'implementationpacket'),
            'idMoveType'=>array('INT','',array(), 'implementationpacket'),
            'idInvoiceType'=>array('INT','',array(), 'implementationpacket'),
            'kefkod'=>array('STRING','',array('nogreekaccent','nospaces', 'upper'), 'implementationpacket'),
            
            'idImplementationMaterial'=> array('ARRAY', array(), array(), 'implementationmaterial'),
            'idMaterial'=> array('ARRAY', array(), array(), 'implementationmaterial'),
            'quantity'=> array('ARRAY', array(), array(), 'implementationmaterial')
            
           
        );
        parent::__construct($input, $app);
        
      
    }
    
    protected function setRedirect()
    {
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=implementation&idProject=' . $state->get('idProject') . '&idProjectState=' . $state->get('idProjectState') , false);
        }
        elseif($state->get('formData')->implementation->isComplete == 1) {
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=project&idProjectState=' . $state->get('idProjectState') . '&id=' . $state->get('idProject') . '#projectSteps', false);
        }
        else 
        {
            
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=implementation&idProjectState=' . $state->get('idProjectState') . '&idProject=' . $state->get('idProject'), false);
           
        }
    }
}
