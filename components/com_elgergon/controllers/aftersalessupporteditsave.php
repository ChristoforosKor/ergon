<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/controllers/aftersaleseditsave.php';
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  * @version 1.0
  * 
  */
class ElgergonControllerAfterSalesSupportEditSave extends ElgergonControllerAfterSalesEditSave {
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            
            $this->submitedValues = array(
            
            'id'=> array('INT', 0, array(), 'aftersalessupport'),
            'isSurfaceOk'=> array('BOOLEAN', 0, array(), 'aftersalessupport'),     
            'isBondageMembraneOk'=> array('BOOLEAN', 0, array(), 'aftersalessupport'),     
            'isBondageMembraneColorOk'=> array('BOOLEAN', '', array(), 'aftersalessupport'),
            'isBondageMembraneGutterOk'=> array('BOOLEAN', 0, array(), 'aftersalessupport'),
            'isBondageMembraneAirOk'=> array('BOOLEAN', 0, array(), 'aftersalessupport'),
            'isPilarOk'=> array('BOOLEAN', 0, array(), 'aftersalessupport'),     
            'isMastichOk'=> array('BOOLEAN', 0, array(), 'aftersalessupport'),  
            'isGutterEntranceOk'=> array('BOOLEAN', 0, array(), 'aftersalessupport'),     
            'isThermalVisualOk'=> array('BOOLEAN', '', array(), 'aftersalessupport'),
            'isSignPlaced'=> array('BOOLEAN', 0, array(), 'aftersalessupport'),
            'idGarbagePlace'=> array('INT', 0, array(), 'aftersalessupport'),
            'idProjectState'=> array('INT', 0, array(), 'aftersalessupport'),
            'afComments'=> array('STRING', '', array('trim'), 'aftersalessupport')
        );
      
        
    }
    
   
}
?>
