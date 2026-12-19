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

 class elgergonViewprojectedit extends ItemViewFormsSubmitable{
    public function render() {
        $energyInspector = $this->data->energyInspector;
        $this->dataProjectHead = $this->data->projectHead;
        $this->projectHeadText = JText::_('COM_ELGERGON_PROJECT');
        $this->dataProject = $this->data->dataProject;
        $this->dataProjectState = $this->data->dataProjectState;
        $this->idProject = $this->dataProject->id;
        $this->forms['project']->setValue('idCustomer', null, (is_numeric($this->data->dataProject->idCustomer) ? $this->data->dataProject->idCustomer :$this->state->get('idCustomer')));
        $this->forms['projectstate']->setValue('idProjectProjectState', null, (is_numeric($this->data->dataProjectState->id) ? $this->data->dataProjectState->id : 0));
        $this->forms['projectstate']->setValue('idProjectState', null, '1');
        $this->forms['projectstate']->setFieldAttribute('idProjectState', 'type', 'hidden');
        $this->forms['projectstate']->setFieldAttribute('stateDate', 'description', JText::_('COM_ELGERGON_DATE_CONTACT_DESC'));
        $this->forms['projectstate']->setValue('stateDate', null, date('Y-m-d'));
     
       // ViewsCommons::setFProgramChangedScript();
        if($this->forms['project']->getValue('idFinancialProgram', null, 0) == 0)
        {
            $this->financialClass = 'style="display:none" ';
        }
        else 
        { 
            $this->financialClass = '';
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
        
        
        //$this->forms['project']->getValue('idMunicipalityProject', null, 'null') . ";
        
         JFactory::getDocument()->addScriptDeclaration(
                "var municipalities = " . json_encode($mnc) . ";
                 var lC= 71;   
                 var lCP = " . $this->forms['project']->getValue('idProjectCounty', null, 71) . ";
                 var mnd = municipalities[lC];
                 var mndp = municipalities[lCP];
                 
                // var eid = " . json_encode($this->state->get('inspectors')) . " ;
                var idMunInitP = " .   ($this->dataProject->idMunicipalityProject == null ? 0: $this->dataProject->idMunicipalityProject) . ";
                var idProjectMechanicInit = " . $this->forms['project']->getValue('idProjectMechanic', null, 'null') . ";
                var idProjectBuilderInit = " . $this->forms['project']->getValue('idProjectBuilder', null, 'null') . ";
                var idProjectPlateManInit = " . $this->forms['project']->getValue('idProjectPlateMan', null, 'null') . ";
                var idProjectTileRoofManInit = " . $this->forms['project']->getValue('idProjectTileRoofMan', null, 'null') . ";
                var idBankContactInit = " . $this->forms['project']->getValue('idBankContact', null, 'null') . ";
                var idEnergyInspectorInit = " . ($energyInspector == null? 'null' : '{id:"' . $energyInspector->id . '", inspectorName: "' . $energyInspector->inspectorName . '"}') . ";
                jQuery(document).ready(function() {
                        jQuery('#elgform').validationEngine();
                    });
                "
            );
         
         
        JHtml::_('bootstrap.framework');
        JHtml::script('media/com_elgergon/js/jquery.validationEngine.js');
        JHtml::script('media/com_elgergon/js/jquery.validationEngine-el.js');
        JHtml::stylesheet('media/com_elgergon/css/magicsuggest-1.3.1.css');
        JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        
        JHTML::Stylesheet("media/com_elgergon/css/validationEngine.jquery.css");
        $this->visithours = $this->data->visithours; 
        $this->cntVisit = count($this->visithours);
//        if($this->basicData['id'] == 0) {
//            $this->linksUrls[0] = $this->commonUrl . '&view=customer&id=' . $this->basicData['idCustomer'];
//        }
       unset($this->linksUrls[0]);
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
            }
            return "";
        }
  }
 ?>