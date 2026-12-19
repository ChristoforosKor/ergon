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

class elgergonViewJobDealDelete extends ItemViewDelete
{
    public function render () {
        $this->deleteMessage .= ' ' . JText::_('COM_ELGERGON_OF_JOBDEAL_SEEN');
        $this->deleteFormAction = $this->commonUrl .'&controller=jobdealdelete&id=' . $this->data->set1->idDeal;
        $this->cancelDeleteFormAction = $this->commonUrl . '&view=jobdeal&id=' . $this->data->set1->idDeal;
        $this->setLayout('deleteitem');
        //$this->basePath = JUri::base();
        return parent::render();       
    }   
}