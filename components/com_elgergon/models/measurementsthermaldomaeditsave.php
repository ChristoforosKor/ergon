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
 
 class ElgergonModelMeasurementsThermalDomaEditSave extends ModelSave
 { 
    function setState(JRegistry $state) {
       parent::setState($state);       
        
            
           $measurements = new stdClass();
           $db = $this->getDb();
           $measurements->idProjectState = $state->get('idProjectState');
              
            $measurements->idHypsometryType = 3;
            $measurements->values = $this->data->hypsometries->hypsometries;
            $measurements->equation = $this->data->hypsometries->eqhypsometries;
            utils::storeHypsometries($db, $measurements);

            $measurements->idHypsometryType = 4;
            $measurements->values = $this->data->hypsometries->dryHeight;
            $measurements->equation = $this->data->hypsometries->eqdryHeight;
            utils::storeHypsometries($db, $measurements);

            $measurements->idHypsometryType = 5;
            $measurements->values = $this->data->hypsometries->area;
            $measurements->equation = $this->data->hypsometries->eqarea;
            utils::storeHypsometries($db, $measurements);

            $measurements->idHypsometryType = 6;
            $measurements->values = $this->data->hypsometries->perimeter;
            $measurements->equation = $this->data->hypsometries->eqperimeter;
            utils::storeHypsometries($db, $measurements);
          
       }
       
       
}
?>