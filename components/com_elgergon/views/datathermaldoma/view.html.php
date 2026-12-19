<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 require JPATH_COMPONENT_SITE . '/views/plugins.php';
 /**
  * Thermal Doma item html view .
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewDataThermalDoma extends ItemViewEditable
{
    public function render () {
       
//        $this->hyspometriesi = $this->data->hypsometriesi;
//        $this->dryHeight = $this->data->dryHeight;
//        $this->area = $this->data->area;
//        $this->perimeter = $this->data->perimeter;
        
     
        $this->dataProjectHead = $this->data->projectHead;
        $this->photos = $this->data->photos;
       // $this->nextStep = $this->data->nextStep;
        $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject').'#projectSteps');
        $this->buttonsTexts[1] = JText::_('COM_ELG_ADD');
        $this->linksTexts[1] = '';
        $this->linksUrls[1] = '';
        $this->buttonsTypes[1] = 'button';
        $this->buttonsActions[1] = 'goToItemEdit1()';
        $script = ' function goToItemEdit1(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['id'] . '&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&view=photoedit&typeview=datathermaldoma" ;}';
        $doc = JFactory::getDocument();
        $doc->addScriptDeclaration($script);
        Plugins::getPluginsFiles($doc);
        return parent::render();
    }
    
    protected function getGoToEditScript()
    {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['id'] . '&idProjectState=' . $this->state->get('idProjectState') . '&idProject=' . $this->state->get('idProject'). '&view=' . $this->basicData['view'] . 'edit" ;}';
    }
    
    
}
 ?>