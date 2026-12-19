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

class elgergonViewJobDealFailEdit extends ItemViewFormsSubmitable{
   
      
    public function render() {
        $this->forms['jobdeal']->setValue('idProjectState', null, $this->basicData['idProjectState']);
        $this->forms['jobdeal']->setValue('idProject', null, $this->basicData['idProject']);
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
        ";
        $doc = JFactory::getDocument();
        $doc->addScriptDeclaration($script);
        JHtml::_('bootstrap.framework');
        JHtml::stylesheet('media/com_elgergon/css/bootstrap-datetimepicker.min.css');
        return parent::render();
    }
}