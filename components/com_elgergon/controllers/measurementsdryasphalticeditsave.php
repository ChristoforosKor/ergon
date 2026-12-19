<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * elgergon class that cset constraints for user input on dry asphaltic measurements.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class MeasurementsDryAsphalticEditSave {
     
    
    public static function getConstraints()
    {
        $data = array(
            'measurementsarea'=>array('STRING', '', array(),'measurements'),
            'measuremetnsareasubt'=> array('STRING', 0, array(), 'measurements'),
            'measuremetnshypsometries'=> array('STRING', 0, array(), 'measurements'),
            'mesuremetnsdryHeight'=> array('STRING', 0, array(), 'measurements'),
            'measurementsPerimeter'=> array('STRING', 0, array(), 'measurements'),
            
            'eqmeasurementsarea'=>array('STRING', '', array(),'measurements'),
            'eqmeasuremetnsareasubt'=> array('STRING', 0, array(), 'measurements'),
            'eqmeasuremetnshypsometries'=> array('STRING', 0, array(), 'measurements'),
            'eqmesuremetnsdryHeight'=> array('STRING', 0, array(), 'measurements'),
            'eqmeasurementsPerimeter'=> array('STRING', 0, array(), 'measurements')
        );
        return $data;
    }
}
?>
