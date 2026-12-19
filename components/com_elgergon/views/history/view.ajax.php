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
  * History html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewHistory extends ItemView
{
    public function render () 
    {
        $state = $this->model->getState();
        $this->forms = $state->get('forms');
        $this->dataProjectHead = $this->data->projectHead;
        return parent::render();
    }
}
 ?>