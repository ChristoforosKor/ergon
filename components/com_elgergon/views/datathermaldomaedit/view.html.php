<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 
 /**
  * Thermal Doma edit html view.
  * @package e-logism.joolma.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewDataThermalDomaEdit extends ItemViewFormsSubmitable{
   
      
      public function render() {
          $this->forms['datathermaldoma']->setValue('idProjectState', null, $this->basicData['idProjectState']);
            $dtb = $this->forms['datathermaldoma']->getValue('appointmentDate');
            if($dtb == null)
            {
                $dt = strtotime('now');
            }
            else {
                $dt = strtotime($dtb);
            }
            $this->forms['datathermaldoma']->setValue('appointmentDate', null, date('d/m/Y H:i', $dt)) ;
        $this->forms['datathermaldoma']->setValue('idProjectState', null, $this->basicData['idProjectState']);
        $this->formsActions['datathermaldoma'] .=  '&idProject=' . $this->basicData['idProject'] . '&idProjectstate=' . $this->basicData['idProjectState'] . '&typeview=datathermaldoma' ;
        $this->dataProjectHead = $this->data->projectHead;
        $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject'));
        $this->idNextStep = $this->data->idNextStep;
       //$this->nextSteps = $this->data->nextSteps;
        $doc = JFactory::getDocument();
        $doc->addStyleSheet('media/' . $this->basicData['option'] . '/css/site.stylesheettf.css');
         JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        return parent::render();
      }
  }
 ?>