<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 /**
  * Customer Item and and associated projects list html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewCustomer extends ItemViewEditable
{
    public function render () {
        $this->set1 = $this->data->set1;
        $this->set2 = $this->data->set2;
        $this->linksTexts[0]= JText::_('COM_ELGERGON_RETURN_TO_LIST_PROJECTS');
        $this->buttonsTexts[0] = JText::_('COM_ELG_EDIT_CUSTOMER_DATA');
        $this->colspans[1]="5";
        
        $this->buttonsTexts[1] = JText::_('COM_ELGERGON_ADD_PROJECT');
        $this->buttonsTypes[1] = "button";
        $this->buttonsActions[1]='goToItemEdit1()';
        $this->linksTexts[1] = JText::_('COM_ELGERGON_RETURN_TO_LIST_PROJECTS');
        unset($this->linksUrls[0]);
        //$this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=projects');
        //$this->linksUrls[1] = JRoute::_($this->commonUrl . '&view=projects');
        $this->linksClasses[1] = "c2";
         $this ->setLayout('customermodal');
        
        $script = ' function goToItemEdit1(){ location.href = "' . $this->commonUrl . '&view=projectedit&idCustomer=' . $this->basicData['id'] .'&Itemid=112" ;}';
        JFactory::getDocument()->addScriptDeclaration($script);
        return parent::render();
    }
    
    
}