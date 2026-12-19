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
  * Dry asphaltic item html view .
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewDataDryAsphaltic extends ItemViewEditable
{
    public function render () {
        //$this->set1 = $this->data->set1;
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject'));
        $this->colspans[0] = "2";
        $this->dataProjectHead = $this->data->projectHead;
        $this->photos = $this->data->photos;
       
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject'));
        $this->buttonsTexts[1] = JText::_('COM_ELG_ADD');
        $this->linksTexts[1] = '';
        $this->linksUrls[1] = '';
        $this->buttonsTypes[1] = 'button';
        $this->buttonsActions[1] = 'goToItemEdit1()';
       // $this->nextStep = $this->data->nextStep;
        $script = ' function goToItemEdit1(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['id'] . '&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&view=photoedit&typeview=datadrysphaltic" ;}';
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