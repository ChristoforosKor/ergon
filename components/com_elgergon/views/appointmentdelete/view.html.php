<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewdelete.php';
 /**
  * Delete photo html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewAppointmentDelete extends ItemViewDelete
{
    public function render () {
        $this->setLayout('deleteitem');
        $this->set1 = $this->data->set1;
        $this->dataProjectHead = $this->data->projectHead;
        $this->deleteMessage .= ' ' . JText::_('COM_ELGERGON_OF_STEP_SEEN');
        $this->deleteFormAction = $this->commonUrl .'&controller=appointmentdelete&id=' . $this->set1->id;
        $this->cancelDeleteFormAction = $this->commonUrl . '&view=appointment&idProjectState=' . $this->set1->id;
//            $idStep = $this->basicData['idStep'];
//            $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
//            $this->linksUrls[0] =  $this->commonUrl . '&view=project&id=' . $this->set1->idProject .'#projectSteps';
//            //unset($this->buttonsTexts[0]);
//            $this->buttonsTypes[1] =  "button";
//            $this->buttonsActions[1]="goToItemEdit1()";
//            $this->buttonsTexts[1] =  JText::_('COM_ELG_ADD');
//            $this->linksTexts[1] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
//            unset($this->linksUrls[1]); // =  $this->commonUrl . '&view=project&id=' . $this->set1->idProject;
//            $this->colspans[1] =  3;
//
//
//            $script= "  function goToItemEdit1() {
//                location.href='" . $this->commonUrl . "&view=calledit&idProject=" . $this->set1->idProject . "&idProjectState=" . $this->set1->id  . "' ;
//            }";
//
//            $doc = JFactory::getDocument();
//            $doc->addScriptDeclaration($script);
//       
//            switch($idStep)
//            {
//                case 3:
//                    $this->legend = JText::_('COM_ELGERGON_DATA_PROPOSAL');
//                    break;
//                default:
//                    $this->legend= JText::_('΄COM_ELGERGON_DATA_APPOINTMENT');
//            }
//            $this->idStep = $idStep;
//            if($idStep == 4 || $idStep == 5 || $idStep == 6 || $idStep == 7)
//            {
//                $proposals = DataUtils::getProposalsData(JFactory::getDbo(), $this->set1->idProject);
//                $this->editProjectState = $proposals->editProjectState;
//                $this->idProject =  $this->set1->idProject;
//                $this->proposals = $proposals->proposals;
//            }
//            $this->idStep = $idStep;
           return parent::render();
    }
}