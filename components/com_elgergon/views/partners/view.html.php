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

class elgergonViewPartners extends ItemViewEditable
{
    public function render () 
    {
        $this->colspans[0] = 4;
        $this->buttonsTexts[0] = JText::_('COM_ELG_ADD');
        unset($this->linksUrls[0]);
        return parent::render();
    }
    
    protected function getGoToEditScript()
    {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&id=0&view=partneredit&idProject=' . $this->basicData['idProject'] . '" ;}';
    }
}
 ?>