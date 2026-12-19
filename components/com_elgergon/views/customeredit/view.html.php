<?php
/**
 * e-logism's online crm.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 
 /**
  * Customer edit html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewcustomeredit extends ItemViewFormsSubmitable{
       public function render() {
       
       // JHtml::_('bootstrap.framework'); 
       // JHtml::script('media/com_elgergon/js/magicsuggest-1.3.1.js');
        JHtml::script('media/com_elgergon/js/bootstrap-datetimepicker.min.js');
        JHtml::script('media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js');
    //    JHtml::stylesheet('media/com_elgergon/css/magicsuggest-1.3.1.css');
        
        JHtml::stylesheet('media/com_elgergon/css/datetimepicker.css');
        JHTML::script("media/com_elgergon/js/jquery.jec.js");
        JHtml::script("media/com_elgergon/js/dust-core-0.3.0.min.js");
        JHTML::script("media/com_elgergon/js/optionstemplate.js");
        JHtml::script('media/com_elgergon/js/jquery.validationEngine.js');
        JHtml::script('media/com_elgergon/js/jquery.validationEngine-el.js');
        
        JHTML::Stylesheet("media/com_elgergon/css/validationEngine.jquery.css");
        unset($this->linksUrls[0]);
        $lID = "";
        $dbM = $this->state->get("municipalities");
        $mnc = array();
       
        foreach($dbM as $item)
        {
            if ($item[2] != $lID) {
                $lID = $item[2];
                $mnc[$lID] = array();
            }
            $mnc[$lID][] = array("value"=>$item[0], "label"=>$item[1]);
        }
        unset($item);
        JFactory::getDocument()->addScriptDeclaration(
                "var municipalities = " . json_encode($mnc) . ";
                 var lC= " . $this->forms['customer']->getValue('idCounty', null, 71) . ";    
                 var mnd = municipalities[lC];
                 var idMunInit = " . $this->forms['customer']->getValue('idMunicipality', null, 71) . ";
                
                "
        );
        
        return parent::render();
       }
  }
 ?>