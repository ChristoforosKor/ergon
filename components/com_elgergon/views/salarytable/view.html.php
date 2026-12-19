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

class elgergonViewSalaryTable extends ItemViewEditable
{   
    public function render() {
        $state = $this->model->getState();
        
        
        $data = $state->get('data');
        $this->salaries = $data->salaries;
        $this->week = $data->week;
        $this->implementationDate = $this->week[0];
        return parent::render();
       
    }
}