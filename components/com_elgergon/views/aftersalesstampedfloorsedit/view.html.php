<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 /**
  * Phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewAfterSalesStampedFloorsEdit extends ItemViewFormsSubmitable
{
    
    public function render() {
        $doc = JFactory::getDocument();
        $doc->addStyleSheet('media/' . $this->basicData['option'] . '/css/site.stylesheettf.css');
//        $script = 'jQuery(document).ready(
//            function(){jQuery("#adminForm2").validate(
//                {
//                    errorElement: "div",
//                    errorClass: "text-danger",
//                    errorPlacement: function(error, element) {
//                        error.appendTo(element.parent());
//                    }
//                }
//            )})';
        //$doc->addScriptDeclaration($script);
        return parent::render();
    }
    
    protected function getGoToEditScript()
    {
        return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&id=' . $this->basicData['id'] . '&idProjectState=' . $this->state->get('idProjectState') . '&idProject=' . $this->state->get('idProject'). '&view=' . $this->basicData['view'] . 'edit" ;}';
    }
    
    
}
 ?>