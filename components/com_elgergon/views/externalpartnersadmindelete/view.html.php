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

class elgergonViewExternalPartnersAdminDelete extends ItemViewDelete
{
    public function render () {
        $this->deleteMessage .= ' ' . JText::_('COM_ELGERGON_OF_PARTNER_SEEN');
        $this->deleteFormAction = $this->commonUrl .'&controller=externalpartnersadmindelete&id=' . $this->basicData['id'];
        $this->cancelDeleteFormAction = $this->commonUrl . '&view=externalpartnersadmin';
        $this->setLayout('deleteitem');
        
       // $this->data = $this->data->data;
        
        return parent::render();
       
    }
    
    
}
 ?>