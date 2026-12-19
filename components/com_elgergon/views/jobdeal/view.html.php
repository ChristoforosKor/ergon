<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 /**
  * Phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewJobDeal extends ItemViewEditable
{
      
    public function render () 
    {
        
        $this -> linksTexts[0] = JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT');
        $this -> dataProjectHead = $this -> data -> projectHead;
        if($this->getLayout() == "jobdealfail")
        {
            unset($this->buttonsTexts[0]);
            $this->linksUrls[0] = 'index.php?option=com_elgergon&Itemid=113&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '#projectSteps';
            $this->editUrl = ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&view=jobdealfailedit&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&idJobDeal=' . $this->data->set1->idDeal . ';}';
            $this->buttonsTexts[0] = JText::_('COM_ELG_EDIT');
           
        }
        else 
        {
            $this->projectHeadText = JText::_('COM_ELGERGON_HEAD_JOB');
            $this->linksUrls[0] = 'index.php?option=com_elgergon&Itemid=113&view=project&id=' . $this->data->set1->idProject . '#projectSteps';
            $this->colspans="8";
            $this->buttonsTexts[0] = JText::_('COM_ELG_ADD');
            
        }  
        $this -> settlements = [];
        $token = JSession::getFormToken();
        foreach($this -> data -> settlements as $item):
            if($item['idStatus'] == 0):
                $item['action0'] = 'Πληρωμή';
                $item['action1'] = '';
                $item['idStatus0'] = 1;
                $item['idStatus1'] = '';
                $item['token'] = $token;
            else:
                $item['action1'] = 'Ανάκληση';
                $item['action0'] = '';
                $item['idStatus1'] = 1;
                $item['idStatus0'] = '';
                $item['token'] = $token;
            endif;
            $item['Itemid'] = $this -> basicData['Itemid'];
            $this -> settlements[] = $item;
        endforeach;
        unset($item);
        
        return parent::render();
    }   
    public function getGoToEditScript() {
        if($this->basicData['layout'] == "jobdealfail")
        {
            return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&view=jobdealfailedit&model=jobdealedit&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] . '&id=' . $this->data->set1->idDeal . '&idStep=7";}';
        }
        else
        {
            return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&view=paymentedit&idJobDeal=' . $this->data->set1->idDeal  . '";}';
        }
    }    
}