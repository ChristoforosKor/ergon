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
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewPhotoDelete extends ItemViewDelete
{
    public function render () {
        $this->deleteMessage .= ' ' . JText::_('COM_ELGERGON_OF_PHOTO_SEEN');
        $this->deleteFormAction = $this->commonUrl .'&controller=photodelete&id=' . $this->basicData['id'] .'&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '&typeview=' . $this->basicData['typeview'] ;
        $this->cancelDeleteFormAction = $this->commonUrl . '&view=' . $this->basicData['typeview'] . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
        $this->setLayout('deleteitem');
        $script = ' function goToItemEdit1(){ location.href = "' . $this->commonUrl . '&view=projectedit&idCustomer=' . $this->basicData['id'] .'" ;}';
        $this->data = $this->data->data;
        JFactory::getDocument()->addScriptDeclaration($script);
        return parent::render();
       
    }
    
    
}
 ?>