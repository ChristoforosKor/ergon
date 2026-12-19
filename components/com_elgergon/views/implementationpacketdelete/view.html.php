<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewdelete.php';
 /**
  * Delete photo html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewImplementationPacketDelete extends ItemViewDelete
{
    public function render () {
      //  $this->state = $this->model->getState();
       // $this->basicData = Utils::getBasicStateData();
       // $this->data = $this->state->get('data');
        $this->deleteMessage .= ' ' . JText::_('COM_ELGERGON_OF_PACKET_SEEN');
        $this->deleteFormAction = $this->commonUrl .'&controller=packetdelete&id=' . $this->basicData['id'] .'&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] ;
        $this->cancelDeleteFormAction = $this->commonUrl . '&view=implementation&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '&idStep=' . $this->basicData['idStep'];
        $this->setLayout('deleteitem');
        $script = '';
       // $this->data = $this->data->data;
        $this->uGroups = JFactory::getApplication()->getUserState("com_elgergon.user_groups");
        $this->basePath = JUri::base();
        JFactory::getDocument()->addScriptDeclaration($script);
        return parent::render();
       
    }
    
    
}
 ?>