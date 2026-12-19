<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/controllers/aftersalessupporteditsave.php';
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  * @version 1.0
  * 
  */
class ElgergonControllerAfterSalesStampedFloorsEditSave extends ElgergonControllerAfterSalesSupportEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            
            $this->submitedValues = array(
            
            'id'=> array('INT', 0, array(), 'aftersalesstampedfloor'),
            'idBeto'=> array('INT', 0, array(), 'aftersalesstampedfloor'),     
            'idGarbiloBeto'=> array('INT', 0, array(), 'aftersalesstampedfloor'),     
            'isShipmentPhotoOk'=> array('INT', 0, array(), 'aftersalesstampedfloor'),
            'betonQuantity'=> array('FLOAT', 0, array(), 'aftersalesstampedfloor'),
            'fiberQuantity'=> array('FLOAT', 0, array('upper','nogreekaccent'), 'aftersalesstampedfloor'),
            'dilution'=> array('FLOAT', 0, array(), 'aftersalesstampedfloor'),     
            'tempereratureBeton'=> array('FLOAT', 0, array(), 'aftersalesstampedfloor'),     
            'temperatureFinishing'=> array('FLOAT', 0, array(), 'aftersalesstampedfloor'),
            'moistureDuringFinish'=> array('STRING', '', array('upper', 'nogreekaccent'), 'aftersalesstampedfloor'),
            'color'=> array('STRING', '', array('upper', 'nogreekaccent'), 'aftersalesstampedfloor'),
            'betonFactory'=> array('STRING', '', array('upper', 'nogreekaccent'), 'aftersalesstampedfloor'),
            'timeBetweenWashAndFinish'=> array('STRING', '', array('upper', 'nogreekaccent'), 'aftersalesstampedfloor'),
            'idJointDimension'=> array('INT', 0, array(), 'aftersalesstampedfloor'),     
            'isOpticalVisual'=> array('BOOLEAN', 0, array(), 'aftersalesstampedfloor'),
            'isSignPlacedOk'=> array('BOOLEAN', 0, array(), 'aftersalesstampedfloor'),
            'isJoinDimensionOk'=> array('BOOLEAN', 0, array(), 'aftersalesstampedfloor'),
            'idGarbagePlace'=> array('INT', 0, array(), 'aftersalesstampedfloor'),
            'idProjectState'=> array('INT', 0, array(), 'aftersalesstampedfloor'),
            'afComments'=> array('STRING', '', array('trim'), 'aftersalesstampedfloor')
                
        );
         
        
    }
    
  
}
?>
