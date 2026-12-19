<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/view.php';
 /**
  * Projects awaitng list html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */
 
  class elgergonViewProjectsAwaiting extends View{
    public function render() 
    {
//        $this->linkClasses = " c2 ";
//        $this->linkText = JText::_('COM_ELGERGON_RETURN_TO_LIST_CUSTOMERS');
//        $this->linkUrl = JRoute::_('index.php?option=com_elgergon&view=customers');
//        $this->footerColSpan="3";
//        $this->uri =  JFactory::getURI();
//        $editCom = $this->uri;
//        $showCom = $this->uri;
//        $editCom->setVar('view', 'customeredit');
//        $showCom->setVar('view', 'customer');
//        $this->editCom = $editCom;
//        $this->showCom = $showCom;
//        
//        
//        $formUri = $this->uri;
//        $formUri->setVar('view', 'customeredit');
//        $this->formAction = JRoute::_('?' . $formUri->getQuery());
//        $this->data = $this->state->get('data');
        $this->set1 = $this->data->set1;
      
        return parent::render();
    }
  }
 ?>