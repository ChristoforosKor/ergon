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

class elgergonViewProtocolDelete extends ItemViewDelete
{
    public function render () {
        $this->deleteMessage .= ' ' . JText::_('COM_ELGERGON_OF_PROTOCOL_SEEN');
        $this->deleteFormAction = $this->commonUrl .'&controller=protocoldelete&id=' . $this->basicData['id'] .'&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] ;
        $this->cancelDeleteFormAction = $this->commonUrl . '&view=protocols&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
        $this->setLayout('deleteitem');
        $script = '';
        $this->data = $this->data;
        $this->basePath = JUri::base();
        JFactory::getDocument()->addScriptDeclaration($script);
        return parent::render();
       
    }
    
    
}
 ?>