<?php
/**
 * e-logism's online crm.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 
 /**
  * Customer edit html view.
  * @package e-logism.joolme.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewDataExistingProblemEdit extends ItemViewFormsSubmitable{
   
      
      public function render() {
        
        $this->formsActions['dataexistingproblem'] = $this->formsActions['dataexistingproblem'] . '&idProject=' . $this->basicData['idProject'];
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject'));
        //$this->idNextStep = $this->data->idNextStep;
        //$this->nextSteps = $this->data->nextSteps;
        $doc = JFactory::getDocument();
        $doc->addStyleSheet('media/' . $this->basicData['option'] . '/css/site.stylesheettf.css');
        JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        return parent::render();
      }
  }
 ?>