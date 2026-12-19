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

class elgergonViewImplementation extends ItemViewEditable
{
    public function render () {
        $inp = JFactory::getApplication()->input;
        $this->isReadOnly = $inp->getInt('ro',0);
        $this->showPersonnel = $inp->getInt('shp', 0);
        $this->personnel = $this->data->personnel;

        $iDate = $this->data->implementation->implementationDate;
        $this->implementationDate = ($iDate != ''? CommonUtils::getDateFormated ($iDate, 'd /m /Y ') : '');
        $this->dataProjectHead = $this->data->projectHead;
        $this->projectHeadText = JText::_('COM_ELGERGON_PROJECT');
        
        
        $this->buttonsTexts[0] = JText::_('COM_ELG_EDIT');
        $this->colspans[0] = 5;
        unset($this->linksUrls[0]);
        $this->linksUrls[1] = $this->commonUrl . '&view=implementationmaterialedit&idImplementation=' . $this->data->implementation->id .'&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject']; 
        
       // $this->buttonsTypes[1] = 'button';
       // $this->buttonsActions[1] = 'goToItemEdit1()';
      //  $this->buttonsTexts[1] = JText::_('COM_ELG_EDIT');
        $this->colspans[1] = 8;
      //  $script = 'function goToItemEdit1(){ location.href = "' . $this->commonUrl . '&view=implementationmaterialedit&idImplementation=' . $this->data->implementation->id .'&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '";}';
      //  $doc = JFactory::getDocument();
       // $doc->addScriptDeclaration($script);
        
        $this->linkToDelete = $this->commonUrl . '&view=implementationpacketdelete&controller=controllerdelete&model=implementation&delPrev=implementationpacketdeleteitem'.'&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'];
        
        $this->linksTexts[2] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this->linksUrls[2] = $this->commonUrl . '&view=project&id=' . $this->data->implementation->idProject . '&idProjectSate=' . $this->basicData['idProjectState'] . '#projectSteps';
        $this->uGroups = JFactory::getApplication()->getUserState("com_elgergon.user_groups");
        return parent::render();
    }
    
    public function getGoToEditScript() {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&view=implementationpersonneledit&idImplementation=' . $this->data->implementation->id .'&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '";}';
    }  
}