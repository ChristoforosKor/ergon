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
  * Customers list html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */
 
  class elgergonViewcustomers extends ItemViewEditable{
    public function render() 
    {

        unset($this->linksUrls[0]);
        $this->buttonsTexts[0] = JText::_('COM_ELG_ADD');
        $this->colspans[0] = "5";
        $this->set1 = $this->data->set1;
        $this->forms = $this->state->get('forms');
        return parent::render();
    }
    
    protected function getGoToEditScript()
    {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&view=customeredit;"}';
    }
  }
 ?>