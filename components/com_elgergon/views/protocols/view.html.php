<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 /**
  * Proposals list html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */
 
  class elgergonViewProtocols extends ItemViewEditable{
    public function render() 
    {
        
        $this->projectHeadText = JText::_('COM_ELG_ERGON_DELIVERY_PROTOCOLS');
        $this->linksUrls[0] = $this->commonUrl .'&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] .'#projectSteps';
        $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this->buttonsTexts[0] = JText::_('COM_ELG_ADD');
        $this->colspans="2";
        $this->dataProjectHead = $this->data->projectHead;
        
        
        
        return parent::render();
    }
    
    public function getGoToEditScript() {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['id'] . '&view=protocols&model=protocols&controller=protocolmakefile&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&completed=1&' . JSession::getFormToken()  . '=1";}';
    }
  }
 ?>