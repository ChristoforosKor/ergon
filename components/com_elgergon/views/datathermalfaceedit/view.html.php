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
  * Thrmal face edit html view.
  * @package e-logism.joolma.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewDataThermalFaceEdit extends ItemViewFormsSubmitable{
   
      
      public function render() {
        $this->forms['datathermalface']->setValue('idProjectState', null, $this->basicData['idProjectState']);
         $dtb = $this->forms['datathermalface']->getValue('appointmentDate');
         if($dtb == null)
         {
             $dt = strtotime('now');
         }
         else {
             $dt = strtotime($dtb);
         }
         $this->forms['datathermalface']->setValue('appointmentDate', null, date('d/m/Y H:i', $dt)) ;
        $this->forms['datathermalface']->setValue('idProjectState', null, $this->basicData['idProjectState']);
        $this->formsActions['datathermalface'] .=  '&idProject=' . $this->basicData['idProject'] . '&idProjectstate=' . $this->basicData['idProjectState'] . '&typeview=datathermalface' ;
        $this->dataProjectHead = $this->data->projectHead;
        $this->linksUrls[0] = $this->commonUrl .'&view=datathermalface&id=' . $this->basicData['id'] . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
        $this->idNextStep = $this->data->idNextStep;
       // $this->nextSteps = $this->data->nextSteps;
        $doc = JFactory::getDocument();
        $doc->addStyleSheet('media/' . $this->basicData['option'] . '/css/site.stylesheettf.css');
         JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        return parent::render();
      }
  }
 ?>