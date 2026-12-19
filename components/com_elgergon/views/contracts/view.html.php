<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 // require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 /**
  * Proposals list html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */
 
  class elgergonViewContracts extends ItemViewEditable // ItemViewFormsSubmitable{
  {
    public function render() 
    {
        $this->set1 = $this->data->set1;
        $this->projectHeadText = JText::_('COM_ELG_ERGON_PRINT_CONTRACTS');
        $this->linksUrls[0] = $this->commonUrl .'&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '&idProjectState=' . $this -> basicData['idProjectState']  . '#projectSteps';
        $this->linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this->colspans="3";
      //  unset($this->buttonsText[0]);
        //$this->buttonsTexts[0] = JText::_('COM_ELG_ADD');
        if(count($this->set1) == 0) 
        {
            $this->buttonsTexts[0] = JText::_('COM_ELG_ADD');
            $this->buttonsTypes[0] = "button";
            $this->buttonsActions[0] = 'javascript:location.href=\'index.php?option=com_elgergon&Itemid=113&controller=contractmakefile&idStep=' . $this->queryVars['idStep'] . '&idProject=' . $this->queryVars['idProject']. '&idProjectState=' . $this -> basicData['idProjectState'] . '\';'  ;
        }
        else
        {
            if($this->set1[0]->idProjectStep == 90)
            {
                $this->buttonsTexts[0] = JText::_('COM_ELGERGON_COMLETED');
                $this->buttonsTypes[0] = "button";
                $this->buttonsActions[0] = 'javascript:location.href=\'index.php?option=com_elgergon&Itemid=113&controller=contractcomplete&idStep=' . $this->queryVars['idStep'] . '&idProject=' . $this->queryVars['idProject']. '&idProjectState=' . $this -> basicData['idProjectState'] .  '\'' ;
            }
            else 
            {
                unset($this->buttonsTexts[0]);
            }
        }
        
       // if(isset($this->data->forms)) {
        //    $this->forms = $this->data->forms;
       /// }
       // $this->formsActions['contract'] = $this->commonUrl . '&controller=contractmakefile&idProject=' . $this->queryVars['idProject'] . '&idStep=' . $this->queryVars['idStep'];
        $this->dataProjectHead = $this->data->projectHead;
        $this->basePath = JUri::base();
        
        return parent::render();
    }
    
    public function getGoToEditScript() {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['id'] . '&view=contractedit&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '";}';
    }
  }