<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 /**
  * Phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewPayment extends ItemViewEditable
{
    public function render () {
        $this->projectHeadText = JText::_('COM_ELGERGON_PROJECT_PAYMENT');
        $this->dataProjectHead = $this->data->projectHead;
        $this->linksUrls[0] = 'index.php?option=com_elgergon&Itemid=116&lang=el&view=jobdeal&id=' . $this->data->set2->idJobDeal;
        return parent::render();
    }
    
     public function getGoToEditScript() {
        return ' function goToItemEdit0(){ location.href = "index.php?option=com_elgergon&Itemid=116&lang=el&id=' . $this->basicData['id'] . '&view=paymentedit&idJobDeal=' . $this->data->set2->idJobDeal . '";}';
    }
}
