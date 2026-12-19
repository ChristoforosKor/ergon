<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 //require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
 //require 'datautils.php';
 require_once JPATH_SITE . '/components/com_elgergon/models/modelsavestep.php';
 /**
  * Data stamped floor save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataFloorElevationEditSave extends ModelSaveStep
 { 
    function setState(JRegistry $state) {
       parent::setState($state);   
       
       DataUtils::setDataFooter($this->tables['datafloorelevation'], $this->data->datafooter);
       $res = $this->tables['datafloorelevation']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['datafloorelevation']->getErrors());
       }
       else 
       {
           $idProjectState = $state->get('idProjectState');
           $this->tables['projectsstates']->id = $this->tables['datafloorelevation']->idProjectState;
          //$this->tables['projectsstates']->stateComments = $this->tables['datafloorelevation']->technicianComments;
           $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);
            $this->tables['datathermalcommon'] -> delete ( $idProjectState );
           $this->tables['datathermalcommon'] -> bind ( $this -> data -> datathermalcommon  );
           $this->tables['datathermalcommon'] -> projectstate_id =  $idProjectState ;
           $this->tables['datathermalcommon']  -> insertWithUniqueKey();
           if(!$res)
           {
               $state->set('errors', $this->tables['projectsstates']->getErrors());
           }
           else
           {
               $db = $this->getDb();
               $hypsometries = new stdClass();
               $hypsometries->idProjectState = $idProjectState;
               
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
       
    }
}
?>