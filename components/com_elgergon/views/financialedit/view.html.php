<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
  require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 /**
  * Phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewFinancialEdit extends ItemViewFormsSubmitable
{
    public function render () 
    {
        $this->formsActions['projectstate'] .= '&idProject=' . $this->queryVars['idProject'];
//         $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
//        if($this->getLayout() == "jobdealfail")
//        {
//            unset($this->buttonsTexts[0]);
//            $this->linksUrls[0] = $this->commonUrl .'&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '#projectSteps';
//            
//        }
//        else 
//        {
//            $this->projectHeadText = JText::_('COM_ELGERGON_HEAD_JOB');
//            $this->linksUrls[0] = $this->commonUrl .'&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '#projectSteps';
//            $this->colspans="6";
//            $this->buttonsTexts[0] = JText::_('COM_ELG_ADD');
//        }   
//        
//        
        $this->dataProjectHead = $this->data->projectHead;
        return parent::render();
    }
//    
//    public function getGoToEditScript() {
//        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['id'] . '&view=paymentedit&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&idJobDeal=' . $this->data->set1->idDeal . '";}';
//    }
    
    
}
 ?>