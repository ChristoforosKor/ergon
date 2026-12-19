<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 /**
  * Appointment Item html view.
  * @package e-logism.ergon.site.
  * @subpackage views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewAppointment extends ItemViewEditable
{
    public function render () {
            $this->set1 = $this->data->set1;
            $this->dataProjectHead = $this->data->projectHead;
            $idStep = $this->basicData['idStep'];
            $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
            $this->linksUrls[0] =  $this->commonUrl . '&view=project&id=' . $this->set1->idProject .'#projectSteps';
            $this->buttonsTypes[1] =  "button";
            $this->buttonsActions[1]="goToItemEdit1()";
            $this->buttonsTexts[1] =  JText::_('COM_ELG_ADD');
            $this->linksTexts[1] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
            unset($this->linksUrls[1]); 
            $this->colspans[1] =  3;
            $script= "  function goToItemEdit1() {
                location.href='" . $this->commonUrl . "&view=calledit&idProject=" . $this->set1->idProject . "&idProjectState=" . $this->set1->id  . "' ;
            }";

            $doc = JFactory::getDocument();
            $doc->addScriptDeclaration($script);
        
            switch($idStep)
            {
                case 3:
                    $this->legend = JText::_('COM_ELGERGON_DATA_PROPOSAL');
                    break;
                default:
                    $this->legend= JText::_('΄COM_ELGERGON_DATA_APPOINTMENT');
            }
            $this->idStep = $idStep;
            if($idStep == 4 || $idStep == 5 || $idStep == 6 || $idStep == 7)
            {
                $proposals = DataUtils::getProposalsData(JFactory::getDbo(), $this->set1->idProject);
                $this->editProjectState = $proposals->editProjectState;
                $this->idProject =  $this->set1->idProject;
                $this->proposals = $proposals->proposals;
            }
            $this->idStep = $idStep;
            $this -> idProjectType =   $this->dataProjectHead -> idProjectType;
        return parent::render();
    }
    
    protected function getGoToEditScript() {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&idProjectState=' . $this->data->set1->id . '&idProject=' .  $this->data->set1->idProject . '&idStep=' . $this->data->set1->idProjectStep .'&view=appointmentedit&edit=1" ;}';
    }
}
?>