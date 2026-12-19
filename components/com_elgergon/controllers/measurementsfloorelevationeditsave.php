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
class MeasurementsFloorElevationEditSave {
    public static function getConstraints()
    {
        $data = array(
            'measurementsHypsometriesOutside'=>array('STRING', '', array(),'hypsometries'),
            'measurementsHypsometriesInside'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementAreaOutside'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementAreaInside'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementPerimetricOutside'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementPerimetricInside'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementsHypsometriesOutside'=>array('STRING', '', array(),'hypsometries'),
            'eqmeasurementsHypsometriesInside'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementAreaOutside'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementAreaInside'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementPerimetricOutside'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementPerimetricInside'=> array('STRING', 0, array(), 'hypsometries'), 
                  
             
        );
        return $data;        
    }
}
?>
