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
class ElgergonControllerProposalEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'proposal'),
            'idProjectState'=> array('INT', 0, array(), 'proposal'),
            'proposalTitle'=> array('STRING', '', array(), 'proposal'),
            'idProposalRank'=> array('INT', '', array(), 'proposal'),
            'comments'=> array('STRING', '', array(), 'proposal')
        );
        parent::__construct($input, $app);
        $this->basicData['proposalFile'] = $this->getInput()->files->get('proposalFile',null);
        $this->basicData['proposalSheet'] = $this->getInput()->files->get('proposalSheet',null);
      
    }
    
    protected function setRedirect()
    {
        
        
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') . '&idProjectState=' . $state->get('idProjectState') . '&idProject=' . $state->get('idProject'), false);
        }
        else {
            if($state->get('completed',0) == 1)
            {
                $this->redirectUrl = JRoute::_('index.php?option=com_elgergon&Itemid=113&view=project&id=' . $state->get('idProject') . '#projectSteps', false);
            }
            else
            {
                $view =  $this -> input ->getCmd('ret', 'proposals');
                $this->redirectUrl = JRoute::_($this->commonUrl . '&view=' . $view . '&idProjectState=' . $state->get('idProjectState') . '&id=' . $state->get('id') . '&idProject=' . $state->get('idProject') . '&canGoForward=' . $state->get('canGoForward'), false);
            }
        }
    }       

}
