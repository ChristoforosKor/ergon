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
class ElgergonControllerAfterSalesDryBasementEditSave extends ElgergonControllerAfterSalesEditSave {
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            
            $this->submitedValues = array(
            
            'id'=> array('INT', 0, array(), 'aftersalesdrybasement'),
            'isJettingOk'=> array('BOOLEAN', 0, array(), 'aftersalesdrybasement'),     
            'isHairPinsRemoved'=> array('BOOLEAN', 0, array(), 'aftersalesdrybasement'),     
            'isAntiCorrosionExists'=> array('BOOLEAN', '', array(), 'aftersalesdrybasement'),
            'sideMethod'=> array('STRING', '', array('upper','nogreekaccent','trim'), 'aftersalesdrybasement'),
            'isArmodiakopiComleted'=> array('BOOLEAN', 0, array(), 'aftersalesdrybasement'),
            'isDrainageCompleted'=> array('BOOLEAN', 0, array(), 'aftersalesdrybasement'),     
            'supportType'=> array('STRING', '', array('upper','nogreekaccent','trim'), 'aftersalesdrybasement'),     
            'isOpticalVisualOk'=> array('BOOLEAN', 0, array(), 'aftersalesdrybasement'),
            'isSignPlacedOk'=> array('BOOLEAN', 0, array(), 'aftersalesdrybasement'),
            'isSupportStandrd'=> array('BOOLEAN', 0, array(), 'aftersalesdrybasement'),
            'idGarbagePlace'=> array('INT', 0, array(), 'aftersalesdrybasement'),
            'idProjectState'=> array('INT', 0, array(), 'aftersalesdrybasement'),
            'afComments'=> array('STRING', '', array('trim'), 'aftersalesdrybasement')
        );
      
        
    }
}
?>
