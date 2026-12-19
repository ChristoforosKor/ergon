<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/models/aftersalesedit.php';
 /**
  * Stamped Floor edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelAfterSalesStampedFloorsEdit extends ElgergonModelAfterSalessEdit { 
    function getState() {
        $this->formName = 'aftersalesstampedfloor';
        $this->tableName = 'aftersalesstampedfloor';
        return parent::getState();
    }
    
}
?>