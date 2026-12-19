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
  * Data floor elevation edit html view.
  * @package e-logism.joolma.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewDataFloorElevationEdit extends ItemViewFormsSubmitable{
   
      
      public function render() {
        $dtb = $this->forms['datafloorelevation']->getValue('appointmentDate');
        if($dtb == null)
        {
            $dt = strtotime('now');
        }
        else {
            $dt = strtotime($dtb);
        }
        $this->forms['datafloorelevation']->setValue('appointmentDate', null, date('d/m/Y H:i', $dt)) ;
        $this->forms['datafloorelevation']->setValue('idProjectState', null, $this->basicData['idProjectState']);
        $this->formsActions['datafloorelevation'] .=  '&idProject=' . $this->basicData['idProject'] . '&idProjectstate=' . $this->basicData['idProjectState'] . '&typeview=datafloorelevation' ;
        $this->dataProjectHead = $this->data->projectHead;
      
        $this->linksUrls[0] = $this->commonUrl .'&view=datafloorelevation&id=' . $this->basicData['id'] . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
      //  $this->idNextStep = $this->data->idNextStep;
    //    $this->nextSteps = $this->data->nextSteps;
//        $script = " function getItemId(){ return " . $this->basicData['idProjectState'] . ";}";
//        JFactory::getDocument()->addScriptDeclaration($script);
        $doc = JFactory::getDocument();
        $doc->addStyleSheet('media/' . $this->basicData['option'] . '/css/site.stylesheettf.css');
         JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        return parent::render();
      }
  }
 ?>