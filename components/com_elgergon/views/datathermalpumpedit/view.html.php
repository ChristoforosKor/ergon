<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 
 /**
  * Data lamps edit html view.
  * @package e-logism.joolma.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

class elgergonViewDataThermalPumpEdit extends ItemViewFormsSubmitable
{
    public function render () {
        $dtb = $this->forms['datafooter']->getValue('appointmentDate');
        if($dtb == null)
        {
            $dt = strtotime('now');
        }
        else {
            $dt = strtotime($dtb);
        }
        
         
        if ( $this->forms['datafooter'] -> getValue('idNextStep') === '0' ) {           
            $this -> forms['datafooter'] -> setValue('idNextStep', null, 11);
            $this -> forms['datafooter'] -> setValue('idAppointmentType', null, 4);
        }
        
        $this->formsActions['datathermalpump'] .=  '&idProject=' . $this->basicData['idProject'] . '&idProjectstate=' . $this->basicData['idProjectState'] . '&typeview=datathermalpump' ;
        $this->dataProjectHead = $this->data->projectHead;
        $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject'));
        $this -> prices = $this -> data -> prices;
        $this -> priceId = $this -> data -> thermalpump -> price_id;
        $this -> typeId = $this -> data -> thermalpump -> type_id;
        $option = $this->basicData['option'];
        
        $doc = JFactory::getDocument();
        $doc -> addStyleSheet("media/$option/css/site.stylesheettf.css");
      
        $doc -> addStyleSheet("media/$option/css/validationEngine.jquery.css");
      
        $doc -> addScript("media/$option/js/jquery.validationEngine.js");
        $doc -> addScript("media/$option/js/jquery.validationEngine-el.js");
        $doc -> addScriptDeclaration("var elgData = {};  elgData.storedData = " . json_encode( isset($this -> data -> storedData) ? $this -> data -> storedData: new stdClass));
  
        return parent::render();
    }
}