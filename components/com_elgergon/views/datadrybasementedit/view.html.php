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
  * Dry basement edit html view.
  * @package e-logism.joolma.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewDataDryBasementEdit extends ItemViewFormsSubmitable{
   
      
      public function render() {
        $dtb = $this->forms['datadrybasement']->getValue('appointmentDate');
        if($dtb == null)
        {
            $dt = strtotime('now');
        }
        else {
            $dt = strtotime($dtb);
        }
        $this->forms['datadrybasement']->setValue('appointmentDate', null, date('d/m/Y H:i', $dt)) ;
        
        $this->forms['datadrybasement']->setValue('idProjectState', null, $this->basicData['idProjectState']);
        $this->formsActions['datadrybasement'] .=  '&idProject=' . $this->basicData['idProject'] . '&idProjectstate=' . $this->basicData['idProjectState'] . '&typeview=datadrybasement' ;
        $this->dataProjectHead = $this->data->projectHead;
        $this->linksUrls[0] = $this->commonUrl .'&view=datadrybasement&id=' . $this->basicData['id'] . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
       // $this->idNextStep = $this->data->idNextStep;
       // $this->nextSteps = $this->data->nextSteps;
        $doc = JFactory::getDocument();
        $doc->addStyleSheet('media/' . $this->basicData['option'] . '/css/site.stylesheettf.css');
         JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        return parent::render();
      }
  }
 ?>