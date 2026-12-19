<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 include JPATH_COMPONENT_SITE . '/models/aftersalesedit.php';
 /**
  * Stamped Floor edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelAfterSalesSupportEdit extends ElgergonModelAfterSalessEdit{ 
    
    
    public function getState() {
        $this->formName = 'aftersalessupport';
        $this->tableName = 'aftersalessupport';
        return parent::getState();
    }
}
?>