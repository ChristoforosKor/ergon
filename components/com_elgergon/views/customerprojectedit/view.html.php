<?php
/**
 * e-logism's online crm.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewforms.php';
 

 /**
  * Project Customer's first phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * @version  1.0 
  */
  class elgergonViewcustomerprojectedit extends ItemViewForms
 {
    public function render() {
        $d = $this->data;
        $this->buttonsTexts[0] = JText::_('COM_ELG_SUBMIT');
       // $this->buttonsTypes[0] = 'button';
       // $this->buttonsActions[0] = 'javascript:jQuery(\'#elgform\').submit()';
        $this->linksTexts[0] = JText::_('COM_ELG_RETURN_TO_HOME');
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=elgergon');
        $this->formsActions['customerproject'] = $this->commonUrl . '&controller=customerprojecteditsave';
        $this->forms['projectstate']->setValue('idProjectState', null, '1');
        $this->forms['projectstate']->setFieldAttribute('idProjectState', 'type', 'hidden');
        $this->forms['customer']->setValue('idUser', null, JFactory::getUser()->id);
        
        $idCounty = $this->forms['customer']->getFieldAttribute('idCounty', 'default', 0);
        if($idCounty != 0)
        {
            $query = $this->forms['customer']->getFieldAttribute('idMunicipality', 'query');
            $this->forms['customer']->setFieldAttribute('idMunicipality','query', str_replace(0, $idCounty, $query));
            $this->forms['customer']->setFieldAttribute('idMunicipality', 'default', 0);
        }
      
        if($this->forms['projectstate']->getValue('idFinancialProgram', null, 0) == 0)
        {
            $this->financialClass = ' style="display:none" ';
        }
        else 
        {
            $this->fincancialClass = '';
        }
        $lID = "";
        $dbM = $this->state->get("municipalities");
        $mnc = array();
       
        foreach($dbM as $item)
        {
            if ($item[2] != $lID) {
                $lID = $item[2];
                $mnc[$lID] = array();
            }
            $mnc[$lID][] = array("value"=>$item[0], "label"=>$item[1]);
        }
        unset($item);
       
        
        JHtml::_('bootstrap.framework'); 
        
        //JHtml::script('media/com_elgergon/js/jqBootstrapValidation.js');
       // JHTML::_('behavior.formvalidation');
      //   JHtml::script('media/com_elgergon/js/jquery.validate.js'); 
        //JHtml::script('media/com_elgergon/js/jquery.validate.js');
        JHtml::script('media/com_elgergon/js/jquery.validationEngine.js');
        JHtml::script('media/com_elgergon/js/jquery.validationEngine-el.js');
//        $sv =  ' jQuery("#elgform").validate({
//            rules : {
//                moblile : {
//                    required: true,
//                    minlength: 10,
//                    maxlength: 10
//                }
//            }
//        }); ';
        
         
      //  JHtml::stylesheet('media/com_elgergon/css/magicsuggest-1.3.1.css');
        JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        JHTML::Stylesheet("media/com_elgergon/css/bootstrap-combobox.css");
        JHTML::Stylesheet("media/com_elgergon/css/validationEngine.jquery.css");
        JFactory::getDocument()->addScriptDeclaration(
                "var municipalities = " . json_encode($mnc) . ";
                 var lC= 71;   
                 var lCP = 71;
                 var mnd = municipalities[lC];
                 var mndp = municipalities[lCP];
                 var idMunInitP = null;
                 var idMunInit = null;
                 var idEnergyInspectorInit = {id: 0, inspectorName: ''};
                "
        );
      //  ViewsCommons::setFProgramChangedScript();
        $this->visithours = array(); 
        $this->cntVisit = count($this->visithours);
        return parent::render();
    }
    
    protected function getCheckedVisit($checkValue, $data) 
        {
           
            for ($i = $this->cntVisit-1; $i >=0; $i--)
            {
                if (in_array($checkValue, $data[$i]))
                {
                    return ' checked="checked" ';
                }
                return "";
            }
            
        }
  }
 ?>