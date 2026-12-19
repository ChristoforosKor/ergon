<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
  require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemview.php';
 /**
  * Projects list html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */
class elgergonViewPersonnelSalariesPercent extends ItemView{
    public function render()
    {
        $this -> data = $this -> state -> get('data')['salaries'];
        $this -> forms = $this -> state -> get('forms');
        return parent::render();
    }
}