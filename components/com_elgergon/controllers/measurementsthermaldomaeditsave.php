<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 
 /**
  * elgergon class that set constraints for user input on data dry asphaltic measurements.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class MeasurementsThermalDomaEditSave {
    public static function getConstraints()
    {
        $data = array(
            'hypsometries'=>array('STRING', '', array(),'hypsometries'),
            'area'=> array('STRING', 0, array(), 'hypsometries'),
            'perimeter'=> array('STRING', 0, array(), 'hypsometries'),
            'dryHeight'=> array('STRING', 0, array(), 'hypsometries'),
            
            'eqhypsometries'=>array('STRING', '', array(),'hypsometries'),
            'eqarea'=> array('STRING', 0, array(), 'hypsometries'),
            'eqperimeter'=> array('STRING', 0, array(), 'hypsometries'),
            'eqdryHeight'=> array('STRING', 0, array(), 'hypsometries')      
             
        );
        return $data;        
    }
}
?>
