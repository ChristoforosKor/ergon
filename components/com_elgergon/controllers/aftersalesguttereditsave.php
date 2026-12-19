<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/controllers/aftersaleseditsave.php';
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  * @version 1.0
  * 
  */
class ElgergonControllerAfterSalesGutterEditSave extends ElgergonControllerAfterSalesEditSave {
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            
            $this->submitedValues = array(
            
            'id'=> array('INT', 0, array(), 'aftersalesgutter'),
            'isSiliconOk'=> array('BOOLEAN', 0, array(), 'aftersalesgutter'),     
            'isPolyourethanOk'=> array('BOOLEAN', 0, array(), 'aftersalesgutter'),     
            'isGradePlacedOk'=> array('BOOLEAN', 0, array(), 'aftersalesgutter'),
            'isGutterCollectorOk'=> array('BOOLEAN', 0, array(), 'aftersalesgutter'),
            'idSupportType'=> array('INT', 0, array('upper','nogreekaccent'), 'aftersalesgutter'),
            'idSupportDistance'=> array('INT', 0, array(), 'aftersalesgutter'),     
            'tileGutterDistance'=> array('STRING', '', array('upper', 'nogreekaccent'), 'aftersalesgutter'),     
            'isNotGradeInformed'=> array('BOOLEAN', 0, array(), 'aftersalesgutter'),
            'isGutterChecked'=> array('BOOLEAN', 0, array(), 'aftersalesgutter'),
            'isGutterCheckedOnCustomer'=> array('BOOLEAN', 0, array(), 'aftersalesgutter'),
            'isOpticalImageOk'=> array('BOOLEAN', 0, array(), 'aftersalesgutter'),     
            'isSignPlacedOk'=> array('BOOLEAN', 0, array(), 'aftersalesgutter'),
            'idGarbagePlace'=> array('INT', 0, array(), 'aftersalesgutter'),
            'idProjectState'=> array('INT', 0, array(), 'aftersalesgutter'),
            'afComments'=> array('STRING', '', array('trim'), 'aftersalesgutter')
        );
      
        
    }
    
}
?>
