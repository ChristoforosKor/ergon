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

 class elgergonViewImplementationPersonnelEdit extends ItemViewFormsSubmitable{
    public function render() {
        $this->linksUrls[0] = $this->commonUrl .'&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '#projectSteps' ;
        $this->colspans="5";
        $this->buttonsTexts[0] = JText::_('COM_ELG_SUBMIT');
        $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $inp = JFactory::getApplication()->input;
        $ret = $inp->getString('ret','');
        $this->idImplementation = $inp->getInt('idImplementation');
        $this->dataProjectHead = $this->data->projectHead;
        $this->personnel = $this->data->personnel;
        //$this->forms['implementationpersonnel']->setValue('idImplementation', null,  $this->state->get('idImplementation', 0));
        //$this->formsActions['implementationpersonnel'] .= '&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&ret=' . $ret;
        $this->queryVars['controller'] = $this->queryVars['view'] . 'save';
        unset($this->queryVars['view']);
        $this->formAction = 'index.php?' . $this->currentUri->buildQuery($this->queryVars);
        return parent::render();
    }
    
  }
 ?>