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

  class elgergonViewJobDealEdit extends ItemViewFormsSubmitable{
   
      
      public function render() {
        $input = JFactory::getApplication()->input;
        //$this->forms['jobdeal']->setValue('idProjectState', null, $this->basicData['idProjectState']);
        //$this->forms['jobdeal']->setValue('idProject', null, $this->basicData['idProject']);
        $this->forms['jobdeal']->setValue('isNotSuccess', null, 0);
       // $this->forms['jobdeal']->setValue('idProposal', null, $input->getInt('idProposal', 0));
        //$this->forms['jobdeal']-> setFieldAttribute('idPaymentType', 'query', "select id as value, paymentType as  idPaymentType  from #__elg_ergon_paymenttypes where id= 1");
        $this->formsActions['jobdeal'] .=  '&idProject=' . $this->basicData['idProject'] . '&idProjectstate=' . $this->basicData['idProjectState'];
        if(isset($this->queryVars['ret']))
        {
            if($this->queryVars['ret'] == 2)
            {
                $this->linksUrls[0] = 'index.php?option=com_elgergon&Itemid=116&lang=el&view=proposalpaylist&idProject=' . $this->state->get('idProject') . '&idProjectState=' . $this->state->get('idProjectState') . '&idStep=7 '; //index.php?option=com_elgergon&Itemid=116&lang=el&view=jobdeal&id=' . $this->state->get('id') . '&idProjectState=' . $this->state->get('idProjectState') . '&idProject=' . $this->state->get('idProject') . '&idStep=7';
            }
        }
        else
        {
            $this->linksUrls[0] = 'index.php?option=com_elgergon&Itemid=116&lang=el&view=jobdeal&idProjectState=' . $this -> data -> dealIds -> idProjectsStates . '&idProject=' . $this -> data -> dealIds -> idProject . '&idStep=7';
        }
        $this->dataProjectHead = $this -> data -> projectHead;
        $this->forms['jobdeal']->setValue('stateDate', null, CommonUtils::getDateFormated($this->forms['jobdeal']->getValue('stateDate',''), 'd/m/Y'));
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
        ";
         $doc = JFactory::getDocument();
        $doc->addScriptDeclaration($script);
         JHtml::_('bootstrap.framework');
         JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        return parent::render();
      }
  }
 ?>