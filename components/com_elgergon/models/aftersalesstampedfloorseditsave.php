<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 //require 'datautils.php';
 require JPATH_COMPONENT_SITE . '/models/aftersaleseditsave.php';
 /**
  * Stamped Floor edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelAfterSalesStampedFloorsEditSave extends ElgergonModelAfterSalesEditSave{ 
        function setState(JRegistry $state) {
            $this->tableName = 'aftersalesstampedfloor';
            parent::setState($state);   
        }    
}
?>