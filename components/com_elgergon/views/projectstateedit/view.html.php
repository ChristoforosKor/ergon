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
  * Appointment edit html view.
  * @package e-logism.ergon.site.
  * @subpackage views.
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewProjectStateEdit extends ItemViewFormsSubmitable{
     public function render() {
        //$this->forms['appointment']->setValue('appointmentDateRecorded', null, date('Y-m-d h:i:s'));
        $this->forms['projectstate']->setValue('idProjectStep', null, $this->basicData['idStep']);
        
        
        
        
      //  $this->forms['appointment']->setValue('idProjectState', null, $this->basicData['idProjectState']);
        $this->forms['projectstate']->setValue('idProjectProjectState', null, $this->basicData['idProject']);
        
        
        
        
        
        
        $this->formsActions['projectstate'] .= '&idProject=' . $this->basicData['idProject'];
   
        $idStep = $this->basicData['idStep'];
        if($idStep >= 3)
        {
            $this->formsActions['projectstate'] .= '&model=projectstateeditsave';
        }
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject'), 0);
        $script = " function customerInterestClicked() {
                        if($('isNotReallyInterest').getProperty('checked'))
                        {
                            $$('.elg-column.fi').each(function(el)
                            {
                                el.setStyle('display', 'none');
                                el.set('value','');
                            });
                        }
                        else {
                            $$('.elg-column.fi').each(function(el)
                            {
                                el.setStyle('display', 'block');
                                
                            });
                        }
                    }";
        $doc = JFactory::getDocument();
        $doc->addScriptDeclaration($script);
       
//        switch($idStep)
//        {
//            case 1:
//            case 2:
//                $this->legend = JText::_('COM_ELGERGON_PROJECTSTEP_APPOINTMENT_TECHNICIAN');
//                break;
//            case 3:
//                $this->legend = JText::_('COM_ELGERGON_DATA_PROPOSAL');
//                break;
//            default:
//                $this->legend= JText::_('COM_ELGERGON_DATA_APPOINTMENT');
//        }
        $this->legend = JText::_('COM_ELGERGON_PROJECTSTEP_LEGEND_' . $idStep);
        $this->idStep = $idStep;
        JHtml::_('bootstrap.framework');
       
        JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        return parent::render();
    }
  }
 ?>