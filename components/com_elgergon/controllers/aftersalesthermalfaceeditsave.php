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
class ElgergonControllerAfterSalesThermalFaceEditSave extends ElgergonControllerAfterSalesEditSave {
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            
            $this->submitedValues = array(
            
            'id'=> array('INT', 0, array(), 'aftersalesthermalface'),
            'idProjectState'=> array('INT', 0, array(), 'aftersalesthermalface'),
            'areLambadesOk'=> array('BOOLEAN', 0, array(), 'aftersalesthermalface'),     
            'isMarblePointDry'=> array('INT', 0, array(), 'aftersalesthermalface'), 
            'isCustomerRegulationInformed'=> array('BOOLEAN', 0, array(), 'aftersalesthermalface'),    
            'isCustomerVatoInformed'=> array('BOOLEAN', '', array(), 'aftersalesthermalface'),   
            'isTubeAntennas'=> array('INT', 0, array(), 'aftersalesthermalface'),
            'isMastichTapNeed'=> array('BOOLEAN', 0, array(), 'aftersalesthermalface'),     
            'idMastichPoint'=> array('INT', 0, array(), 'aftersalesthermalface'), 
            'areDangareousPoint'=> array('BOOLEAN', '', array(), 'aftersalesthermalface'),
            'isCleanUpOk'=> array('BOOLEAN', 0, array(), 'aftersalesthermalface'),
            'isThermalVisualOk'=> array('INT', 0, array(), 'aftersalesthermalface'),
            'isOpticalVisualOk'=> array('INT', 0, array(), 'aftersalesthermalface'),
            'isSignPlaced'=> array('BOOLEAN', '', array(), 'aftersalesthermalface'),
            'idGarbagePlace'=> array('INT', 0, array(), 'aftersalesthermalface'),
            'afComments'=> array('STRING', '', array('trim'), 'aftersalesthermalface'),
            'idCoverAreaMaterial'=>array('INT', 0 , array(), 'aftersalesthermalface'),
            'isFloorFillOk'=>array('BOOLEAN', 0, array(), 'aftersalesthermalface'),
            'isDryIfNeededOk'=>array('BOOLEAN', 0, array(), 'aftersalesthermalface'),
            'isLowerPolysterineOk'=>array('INT', 0, array(), 'aftersalesthermalface'),
            'isVismataOk'=>array('BOOLEAN', 0, array(), 'aftersalesthermalface'),
            'gluekind'=>array('STRING', 0, array(),  'aftersalesthermalface'),
            'isEdgeOk'=>array('BOOLEAN', 0, array(), 'aftersalesthermalface'),
            'isEdgeRightMethodOk'=>array('BOOLEAN', 0, array(), 'aftersalesthermalface'),
            'idSystem'=>array('INT', 0, array(), 'aftersalesthermalface'),
            'colorcode'=>array('STRING', 0, array(), 'aftersalesthermalface')
        );
   }
}
?>
