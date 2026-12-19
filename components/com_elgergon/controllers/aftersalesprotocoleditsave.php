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
class ElgergonControllerAfterSalesProtocolEditSave extends ElgergonControllerAfterSalesEditSave {
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            
            $this->submitedValues = array(
            
            'id'=> array('INT', 0, array(), 'aftersalesprotocol'),
            'isEpoxydeNeed'=> array('BOOLEAN', 0, array(), 'aftersalesprotocol'),     
            'idEpoxydPoint'=> array('INT', 0, array(), 'aftersalesprotocol'),     
            'isTubeNeedTaped'=> array('BOOLEAN', '', array(), 'aftersalesprotocol'),
            'isTubeNeddTapedComment'=> array('BOOLEAN', 0, array(), 'aftersalesprotocol'),
            'idParapetPoint'=> array('INT', 0, array(), 'aftersalesprotocol'),
            'isMastichTapNeed'=> array('BOOLEAN', 0, array(), 'aftersalesprotocol'),     
            'idMastichPoint'=> array('INT', 0, array(), 'aftersalesprotocol'),     
            'isPointWaterCover'=> array('BOOLEAN', '', array(), 'aftersalesprotocol'),
            'isProblemRoofMoliva'=> array('BOOLEAN', 0, array(), 'aftersalesprotocol'),
            'isAluminumGutterPlaced'=> array('INT', 0, array(), 'aftersalesprotocol'),
            'isPointWaterLake'=> array('INT', 0, array(), 'aftersalesprotocol'),
            'idBesidePoint'=> array('INT', 0, array(), 'aftersalesprotocol'),     
            'isDoubleMembrane'=> array('BOOLEAN', '', array(), 'aftersalesprotocol'),
            'isCleanUpOk'=> array('BOOLEAN', 0, array(), 'aftersalesprotocol'),
            'isLadderCleaned'=> array('INT', 0, array(), 'aftersalesprotocol'),
            'isOpticalVisualOk'=> array('INT', 0, array(), 'aftersalesprotocol'),
            'isSignPlaced'=> array('BOOLEAN', '', array(), 'aftersalesprotocol'),
            'isPillarPaintNeeded'=> array('BOOLEAN', '', array(), 'aftersalesprotocol'),
            'isSpogRemoved'=> array('BOOLEAN', '', array(), 'aftersalesprotocol'),
            'idGarbagePlace'=> array('INT', 0, array(), 'aftersalesprotocol'),
            'idProjectState'=> array('INT', 0, array(), 'aftersalesprotocol'),
            'afComments'=> array('STRING', '', array('trim'), 'aftersalesprotocol')
        );
   }
}
?>
