<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 /**
  * Proposals list html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */
 
  class elgergonViewFilelist extends ItemViewEditable{
    public function render() 
    {
        
        $this->projectHeadText = 'Επιστροφή χρημάτων';
        $this->linksUrls[0] = $this->commonUrl .'&view=project&id=' . $this -> data -> idProject . '&idProjectState=' . $this->basicData['idProjectState'] .'#projectSteps';
        
        $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
     
        $this->colspans="3";
        $this -> files = $this -> data -> files;
        $this -> idProject = $this -> data -> idProject;
        $this -> idProjectStateState = $this -> state -> get('idProjectState');
       
//        if(count($this -> data -> set2) > 0):
//            $this -> idProjectType = $this -> data -> set2 [0] -> idProjectType;
//        else:
//            $this -> idProjectType = 0;
//        endif;
        $this->dataProjectHead = $this->data->projectHead;
//        switch($this->dataProjectHead->idProjectType)
//        {
//            case 1:
//                $this->measurementslayout = "measurementsthermaldoma";
//                break;
//             case 2:
//                $this->measurementslayout = "measurementsthermalface";
//                break;
//            case 4:
//                $this->measurementslayout = "measurementsdrybasement";
//                break;
//            case 5:
//                $this->measurementslayout = "measurementsgutter";
//                break;
//            case 6:
//                $this->measurementslayout = "measurementsdryasphaltic";
//                break;
//            case 7:
//                $this->measurementslayout = "measurementsfloorelevation";
//                break;
//            case 8:
//                $this->measurementslayout = "measurementsstamped";
//                break;
//            case 15:
//                $this->measurementslayout = "measurementsvatodoma";
//                break;
//            
//            default:
//                $this->measurementslayout = "";
//        }
        $this->basePath = JUri::base();
//        if($this->state->get('canGoForward', 0) == 1 )
//        {
//            $this->buttonsTexts[0] = JText::_('COM_ELGERGON_IMPLEMENTATION_STEP_COMPLETE');
//        }
//        else
//        {
//            unset($this->buttonsTexts[0]);
//        }
//        JHTML::stylesheet('media/com_elgergon/select2.min.css');
        return parent::render();
    }
    
//    public function getGoToEditScript() {
//        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['id'] . '&controller=proposaleditsave&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&completed=1&' . JSession::getFormToken()  . '=1";}';
//    }
  }