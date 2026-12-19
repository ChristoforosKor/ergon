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

 class elgergonViewImplementationEdit extends ItemViewFormsSubmitable{
    public function render() {
        $this->formsActions['implementation'] .= '&id=' . $this->basicData['id'] . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] ; 
        JHtml::_('bootstrap.framework');
        JHtml::script('media/com_elgergon/js/jquery.validationEngine.js');
        JHtml::script('media/com_elgergon/js/jquery.validationEngine-el.js');
        JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        JHTML::Stylesheet("media/com_elgergon/css/validationEngine.jquery.css");
        $this->forms['implementation']->setValue('idProjectState', null, $this->basicData['idProjectState']);
        $this->forms['implementation']->setValue('implementationDate', null, CommonUtils::getDateFormated($this->forms['implementation']->getValue('implementationDate'), 'd/m/Y'));
        $this->forms['implementationpacket']->setValue('departure', null, CommonUtils::getDateFormated($this->forms['implementationpacket']->getValue('departure'), 'd/m/Y H:i'));
        $this->linksUrls[0]= $this->commonUrl . '&view=project&id='  . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] .'#projectSteps';
        $this->linksTexts[0]= JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this->dataProjectHead = $this->data->projectHead;
        
        
        
        return parent::render();
    }
    
    
  }
 ?>