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
  * @package e-logism.joomlla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewImplementationPersonnelDelete extends ItemViewDelete
{
    public function render () {
        $this->deleteMessage .= ' ' . JText::_('COM_ELGERGON_OF_PERSONEL_SEEN');
        $this->deleteFormAction = $this->commonUrl .'&controller= implementationpersonneldelete&id=' . $this->basicData['id'] .'&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] ;
        $this->cancelDeleteFormAction = $this->commonUrl . '&view=implementation&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
        $this->setLayout('deleteitem');
        $script = ' function goToItemEdit1(){ location.href = "' . $this->commonUrl . '&view=implementationedit&idCustomer=' . $this->basicData['id'] .'" ;}';
        if(count($this->data->personnel) > 0)
        {
            $this->data = $this->data->personnel[0];
        }
        $this->basePath = JUri::base();
        JFactory::getDocument()->addScriptDeclaration($script);
        return parent::render();
       
    }
    
    
}
 ?>