<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 /**
  * Customer Item and and associated projects list html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewProposalEdit extends ItemViewFormsSubmitable
{
    public function render () {
//        $this->set1 = $this->data->set1;
//        $this->set2 = $this->data->set2;
//        $this->colspans[1]="4";
//        $this->buttonsTexts[1] = JText::_('COM_ELG_ADD');
//        $this->buttonsTypes[1] = "button";
//        $this->buttonsActions[1]='goToItemEdit1()';
//        $this->linksTexts[1] = JText::_('COM_ELGERGON_RETURN_TO_LIST_PROJECTS');
//        $this->linksUrls[1] = JRoute::_($this->commonUrl . '&view=projects');
//        $this->linksClasses[1] = "c2";
//        
//        
//        $script = ' function goToItemEdit1(){ location.href = "' . $this->commonUrl . '&view=projectedit&idCustomer=' . $this->basicData['id'] .'" ;}';
//        JFactory::getDocument()->addScriptDeclaration($script);
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=proposals&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState']);
        $this->dataProjectHead = $this->data->projectHead;
        if ( $this -> data -> projectHead -> idProjectType == 10 )
        {
            $retVal = 'filelist';
        }
        else
        {
            $retVal = 'proposals';
        }
        $this->formsActions['proposal'] .= '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '&ret=' . $retVal; 
        return parent::render();
    }
   
}
