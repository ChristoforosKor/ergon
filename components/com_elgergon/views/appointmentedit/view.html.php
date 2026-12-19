<?php
/**
 * e-logism's online crm.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 
 /**
  * Appointment edit html view.
  * @package e-logism.ergon.site.
  * @subpackage views.
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewAppointmentEdit extends ItemViewFormsSubmitable{
     public function render() {
        $this -> dataProjectHead = $this->state->get('projectHead');
        $this -> idProjectType = $this -> state -> get('idProjectType');
        $this -> forms['appointment']->setValue('idProjectStep', null, $this->basicData['idStep']);
        $this -> forms['appointment']->setValue('idProjectProjectState', null, $this->basicData['idProject']);
        $this -> formsActions['projectstate'] .= '&idProject=' . $this->basicData['idProject'];
        $this -> formActionToDelete  = $this->commonUrl . '&view=appointmentdelete&controller=controllerdelete&model=appointment&delPrev=appointmentdeleteitem&idProjectState=' . $this->basicData['idProjectState'];
        $idStep = $this->basicData['idStep'];
        
        if($idStep >= 3):
            $this->formsActions['projectstate'] = $this->commonUrl . '&controller=projectstateeditsave&model=projectstateeditsave&idProject=' . $this->basicData['idProject'];
            if($this->currentUri->getVar('reset',0) == 1):
                $this->formsActions['projectstate'] .= '&reset=1';
            endif;
        endif;
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=project&id=' . $this->state->get('idProject') . '#projectSteps', false);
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
        $extraData = $this->state->get('extraData');
        $idAppointmentType = 0;
        if(count($extraData) > 0):
            $idAppointmentType = $extraData[0]->idAppointmentType;
        endif;
        if($idAppointmentType > 0 ):
            if($idAppointmentType != 3 && $idAppointmentType != 5):
                $this->legend = JText::_('COM_ELGERGON_SEND_DATE');
            else:
                $this->legend = JText::_('COM_ELGERGON_PROJECTSTEP_LEGEND_47');
            endif;                
        elseif($this->basicData['edit'] > 0):
            $this->legend = JText::_('COM_ELG_EDIT');
        elseif($this->basicData['reset'] == 1):
            $this->legend = JText::_('COM_ELG_RESET');
        else:
            $this->legend = JText::_('COM_ELGERGON_PROJECTSTEP_LEGEND_' . $idStep);
        endif;
        $this->idStep = $idStep;
        if($this->basicData['edit'] == 1):
            $dt = strtotime($this->data->stateDate, time());
            $this->stateDate = date('d/m/Y H:i', $dt);
        else:
            $this->stateDate =  date('d/m/Y') . ' 19:00';
        endif;
        JHtml::_('bootstrap.framework');
        JHtml::stylesheet('media/com_elgergon/css/magicsuggest-1.3.1.css');
        JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        if($idStep == 4 || $idStep == 5):
            $proposals = DataUtils::getProposalsData(JFactory::getDbo(), $this->basicData['idProject']);
            $this->editProjectState = $proposals->editProjectState;
            $this->idProject =  $this->basicData['idProject'];
            $this->proposals = $proposals->proposals;
        endif;
        
        if(isset($this->queryVars['in'])):
            if($this->queryVars['in'] == 1):
                $this->forms['projectstate']->setValue('stateComments', null, '');
            endif;
        endif;
        $this->idStep = $idStep;
        return parent::render();
    }
  }