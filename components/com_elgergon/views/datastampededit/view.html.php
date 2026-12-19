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
  * Data stampled floor edit html view.
  * @package e-logism.joolma.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewDataStampedEdit extends ItemViewFormsSubmitable{
   
      
      public function render() {
            $this->forms['datastamped']->setValue('idProjectState', null, $this->basicData['idProjectState']);
            $dtb = $this->forms['datastamped']->getValue('appointmentDate');
            if($dtb == null)
            {
                $dt = strtotime('now');
            }
            else {
                $dt = strtotime($dtb);
            }
            $this->forms['datastamped']->setValue('appointmentDate', null, date('d/m/Y H:i', $dt)) ;
            
          $this->formsActions['datastamped'] = $this->formsActions['datastamped'] . '&idProject=' . $this->basicData['idProject'];
           $this->dataProjectHead = $this->data->projectHead;
          $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject'));
          //$this->nextSteps = $this->data->nextSteps;
          $this->idNextStep = $this->data->idNextStep;
          $doc = JFactory::getDocument();
          $doc->addStyleSheet('media/' . $this->basicData['option'] . '/css/site.stylesheettf.css');
           JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
          return parent::render();
      }
  }
 ?>