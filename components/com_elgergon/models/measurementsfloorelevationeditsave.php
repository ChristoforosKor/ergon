<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 require_once JPATH_SITE . '/components/com_elgergon/libraries/joomla/models/modelsave.php';
 /**
  * Measurements dry asphaltic save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelMeasurementsFloorElevationEditSave extends ModelSave
 { 
    function setState(JRegistry $state) {
       parent::setState($state);       
        
            
           $hypsometries = new stdClass();
           $db = $this->getDb();
           $hypsometries->idProjectState = $state->get('idProjectState');
              
               $hypsometries->idHypsometryType = 22;
               $hypsometries->values = $this->data->hypsometries->measurementsHypsometriesOutside;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementsHypsometriesOutside;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 23;
               $hypsometries->values = $this->data->hypsometries->measurementsHypsometriesInside;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementsHypsometriesInside;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 24;
               $hypsometries->values = $this->data->hypsometries->measurementAreaOutside;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementAreaOutside;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 25;
               $hypsometries->values = $this->data->hypsometries->measurementAreaInside;
               $hypsometries->equarion = $this->data->hypsometries->eqmeasurementAreaInside;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 26;
               $hypsometries->values = $this->data->hypsometries->measurementPerimetricOutside;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementPerimetricOutside;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 27;
               $hypsometries->values = $this->data->hypsometries->measurementPerimetricInside;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementPerimetricInside;
               utils::storeHypsometries($db, $hypsometries);
          
       }
       
       
}
?>