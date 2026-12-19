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
  * Project Item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

class elgergonViewImplementationReform extends ItemViewEditable
{
    public function render () {
        
        if($this->data->projecState->idProjectStepState == 3)
        {
            $this->setLayout('implementationreadonly');
            unset($this->buttonsTexts[2]);
        }
        else
        {
            $this->buttonsTexts[2] = JText::_('COM_ELGERGON_COMLETED');
        }
        $iDate = $this->data->implementation->implementationDate;
        $this->implementationDate = ($iDate != ''? CommonUtils::getDateFormated($iDate, 'd / m/ Y H:i') : '');
        $this->dataProjectHead = $this->data->projectHead;
        $this->projectHeadText = JText::_('COM_ELGERGON_PROJECT');
        
         $this->buttonsActions[0] = 'goToItemEdit0()';
        $this->buttonsTexts[0] = JText::_('COM_ELG_ADD');
        $this->colspans[0] = 4;
        unset($this->linksUrls[0]);
        
        
        $this->buttonsTypes[1] = 'button';
        $this->buttonsActions[1] = 'goToItemEdit1()';
        $this->buttonsTexts[1] = JText::_('COM_ELG_ADD');
        $this->colspans[1] = 6;
        $script = 'function goToItemEdit1(){ location.href = "' . $this->commonUrl . '&view=implementationmaterialedit&idImplementation=' . $this->data->implementation->id .'&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&ret=implementationreform";}';
        $doc = JFactory::getDocument();
        $doc->addScriptDeclaration($script);
        
        
        $this->buttonsTypes[2] = '';
        $this->buttonsActions[2] = '';
        
        
        $this->linksTexts[2] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this->linksUrls[2] = $this->commonUrl . '&view=project&id=' . $this->data->implementation->idProject . '&idProjectSate=' . $this->basicData['idProjectState'];
        
        return parent::render();
    }
    
     public function getGoToEditScript() {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&view=implementationpersonneledit&idImplementation=' . $this->data->implementation->id .'&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&ret=implementationreform";}';
    }  
   
   
  
}
 ?>