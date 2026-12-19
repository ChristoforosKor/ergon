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
  * Proposals list html view.
  * @package e-logism.joomla.ergon.siet
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */
 
  class elgergonViewSheets extends ItemViewEditable{
    public function render() 
    {
        $this->projectHeadText = JText::_('COM_ELGERGON_PROJECT_ENERGY_SHEETS');
        $this->linksUrls[0] = $this->commonUrl .'&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
        $this->colspans="5";
        $this->buttonsTexts[0] = JText::_('COM_ELG_ADD');
        $this->set1 = $this->data->set1;
        $this->dataProjectHead = $this->data->projectHead;
//        $this->basePath = JUri::base();
        return parent::render();
    }
    
    public function getGoToEditScript() {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['idImplementation'] . '&view=implementationedit&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '";}';
    }
  }
 ?>