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

class elgergonViewDataAluminiumEdit extends ItemViewFormsSubmitable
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
       
        $this->formsActions['dataaluminium'] .=  '&idProject=' . $this->basicData['idProject'] . '&idProjectstate=' . $this->basicData['idProjectState'] . '&typeview=dataaluminium' ;
        $this->dataProjectHead = $this->data->projectHead;
        $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject'));
        if ( $this->forms['datafooter'] -> getValue('idNextStep') === '0' ) {           
            $this -> forms['datafooter'] -> setValue('idNextStep', null, 11);
            $this -> forms['datafooter'] -> setValue('idAppointmentType', null, 4);
        }
        $option = $this->basicData['option'];
        $doc = JFactory::getDocument();
        $doc -> addStyleSheet("media/$option/css/site.stylesheettf.css");
        $doc -> addStyleSheet("media/$option/css/bootstrap-datetimepicker.min.css");
        $doc -> addStyleSheet("media/$option/css/validationEngine.jquery.css");
        $doc -> addStyleSheet("media/$option/css/select2.min.css");
        $doc -> addScript("media/$option/js/jquery.validationEngine.js");
        $doc -> addScript("media/$option/js/jquery.validationEngine-el.js");
        $doc -> addScriptDeclaration("var elgData = {};  elgData.storedData = " . ( isset ( $this -> data -> storedData ) ? json_encode($this -> data -> storedData) : ' {} '  ) );
       // $class = $this -> forms['datapower'] -> getFieldAttribute('current_watt_cost1', 'class', '');
        //$this -> forms['datapower'] -> setFieldAttribute('idNextStep', 'class', "$class validate[required][custom[number]]");
       // $this -> forms['datafooter'] -> setFieldAttribute('current_watt_cost1', 'class', "$class validate[required][custom[number]]");
       // $this -> forms['datapower'] -> setFieldAttribute('current_watt_cost2', 'class', "$class validate[required][custom[number]]");
       // $this -> forms['datapower'] -> setFieldAttribute('kwh_cost', 'class', "$class validate[required][custom[number]]");
       // $this -> forms['datapower'] -> setFieldAttribute('power_cost', 'class', "$class validate[required][custom[number]]");
        return parent::render();
    }
}