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
  * ajax request view.
  * @package e-logism.ergon.site.
  * @subpackage views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewRemote extends View
{
    public function render () {
        
        var_dump($this->basicData);
        return parent::render();
    }
}
?>