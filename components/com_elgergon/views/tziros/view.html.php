<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemview.php';
 /**
  * Phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewTziros extends ItemView
{
    public function render () 
    {
        $state = $this->model->getState();
        $data = $state->get('data');
        $forms = $state->get('forms');
        $this->tzData = $data['tziros'];
        $this->fTziros = $forms['tziros'];
        JFactory::getDocument()->addStyleDeclaration('@media print{ #dateTo_img{display:none} #dateFrom_img{display: none}}');
        JFactory::getDocument()->addStyleDeclaration(' .filters .form-group{width:30%}');
        return parent::render();
    }
}