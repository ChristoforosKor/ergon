<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
// require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
// require 'datautils.php';
 require_once JPATH_SITE . '/components/com_elgergon/libraries/joomla/models/modelsave.php';
 /**
  * Measurements dry asphaltic save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelMeasurementsDryAsphalticEditSave extends ModelSave
 { 
    function setState(JRegistry $state) {
       parent::setState($state);       
        
            
           $measurements = new stdClass();
           $db = $this->getDb();
           $measurements->idProjectState = $state->get('idProjectState');
              
           $measurements->idHypsometryType = 17;
           $measurements->values = $this->data->measurements->measurementsarea;
           $measurements->equation = $this->data->measurements->eqmeasurementsarea;
           utils::storeHypsometries($db, $measurements);
               
           $measurements->idHypsometryType = 19;
           $measurements->values = $this->data->measurements->measuremetnshypsometries;
           $measurements->equation = $this->data->measurements->eqmeasuremetnshypsometries;
           utils::storeHypsometries($db, $measurements);
                              
           $measurements->idHypsometryType = 21;
           $measurements->values = $this->data->measurements->measurementsPerimeter;
           $measurements->equation = $this->data->measurements->eqmeasurementsPerimeter;
           utils::storeHypsometries($db, $measurements);
          
       }
       
       
}
?>