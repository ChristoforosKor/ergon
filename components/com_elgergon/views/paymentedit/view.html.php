<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 
 /**
  * Data job deal edit html view.
  * @package e-logism.joolma.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewPaymentEdit extends ItemViewFormsSubmitable{
   
      
      public function render() {
        
        if($this->forms['payment']->getValue('idJobDeal',null,0) > 0)
        {
            $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=jobdeal&id=' . $this->forms['payment']->getValue('idJobDeal') . '&idProposal=' . $this->state->get('idProposal') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '#projectpayments');
            
        }
        else
        {
            $this->linksUrls[0] = 'index.php?option=com_elgergon&Itemid=116&lang=el&view=proposalpaylist&idProject=' . $this->state->get('idProject') . '&idProjectState=' . $this->state->get('idProjectState') . '&idStep=7 ';
            
        }
        if($this->forms['payment']->getValue('idPaymentType') == 1)
        {
            
        }
        
        
        $this->linksTexts[0] = JText::_('COM_ELG_CANCEL'); 
        $this->colspans[0] =7;
        
        $this->dataProjectHead = $this->data->projectHead;
        $script = "function successClicked(){
            if($('isNotSuccess').getProperty('checked')) {
                $('advanceContainer').addClass('hidden');
                $('competitorContainer').removeClass('hidden');
            }
            else
            {
                $('advanceContainer').removeClass('hidden');
                $('competitorContainer').addClass('hidden');
                
            }
           
        }
         var elgRemain = " . $this -> data -> remain . ";
         var elgInstallments = " . ($this -> data -> installments == '' ? 0 : $this -> data -> installments) . ";";
        $doc = JFactory::getDocument();
        $doc->addScriptDeclaration($script);
        JHtml::_('bootstrap.framework');
        JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        return parent::render();
    }
}