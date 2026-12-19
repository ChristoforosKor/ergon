<?php
/**
 * elogism's online crm.
 * @copyright (c) 2013, e-logism
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 
 /**
  * View for editng project data.
  * @package e-logism.ergon
  * @subpackage views.projectedit
  * @author Christoforos J. Korifidis
  * 
  */

class elgergonViewImplementationMaterialEdit extends ItemViewFormsSubmitable{
    public function render() {
        $this->linksUrls[0] = $this->commonUrl .'&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState']. '#projectState';
        $this->colspans="5";
        $this->buttonsTexts[0] = JText::_('COM_ELG_SUBMIT');
        $this->forms['implementationmaterial']->setValue('idImplementation', null,  $this->state->get('idImplementation', 0));
        $inp = JFactory::getApplication()->input;
        $ret = $inp->getString('ret','');
        $this->formsActions['implementationmaterial'] .= '&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] .'&ret=' . $ret;
        return parent::render();
    }    
}