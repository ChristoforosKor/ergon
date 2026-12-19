<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
// require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
//  require 'datautils.php';
  require_once JPATH_SITE . '/components/com_elgergon/models/modelsavestep.php';
 /**
  * Thermal face save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataThermalFaceEditSave extends ModelSaveStep
 { 
    function setState(JRegistry $state) 
    {
       parent::setState($state);   
       DataUtils::setDataFooter($this->tables['datathermalfaces'], $this->data->datafooter);
       $res = $this->tables['datathermalfaces']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['datathermalfaces']->getErrors());
       }
       else 
       {
          // $idProjectState = $state->get('idProjectState');
           $this->tables['projectsstates']->id = $this->tables['datathermalfaces']->idProjectState;
           $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);
           $this->tables['datathermalcommon'] -> delete ( $this -> tables['datathermalfaces'] -> idProjectState );
           $this->tables['datathermalcommon'] -> bind ( $this -> data -> datathermalcommon  );
           $this->tables['datathermalcommon'] -> projectstate_id =  $this -> tables['datathermalfaces'] -> idProjectState ;
           $this->tables['datathermalcommon']  -> insertWithUniqueKey();
        //  $res = $projectsStates->store();
           if(!$res)
           {
               $state->set('errors', $this->tables['projectsstates']->getErrors());
           }
           else
           {
               $id = $this->tables['datathermalfaces']->id;
               if($id >0)
               {
                   
                    $input = JFactory::getApplication()->input;
                    $db = $this->getDb();
                    $query = $db->getQuery(true);
                    $db->setQuery($query);
                    $query->delete('#__elg_ergon_thermalfaces_padranks')->where('idThermalFace=' . $id);
                    $db->execute();
                    $query->clear();
                    $query->delete('#__elg_ergon_thermalfaces_faceelements')->where('idThermalFace=' . $id);
                    $db->execute();
                    $query->clear();
                    $query->delete('#__elg_ergon_thermalfaces_buildingdetails')->where('idThermalFace=' . $id);
                    $db->execute();
                    $query->clear();
                    $query->delete('#__elg_ergon_thermalfaces_scaffoldings')->where('idThermalFace=' . $id);
                    $db->execute();
                    
                    $pData = new stdClass();
                    $idPadRanks = $input->get('idPadRanks', array(), 'ARRAY');
                    foreach($idPadRanks as $item)
                    {
                        $pData->idThermalFace = $id;
                        $pData->idPadRank = $item;
                        $db->insertObject('#__elg_ergon_thermalfaces_padranks', $pData);
                    }
                    unset($item);  
                    $bData = new stdClass();
                    $idBuildingDetails = $input->get('idBuildingDetails', array(), 'ARRAY');
                    foreach($idBuildingDetails as $item)
                    {
                        $bData->idThermalFace = $id;
                        $bData->idBuildingDetail = $item;
                        $db->insertObject('#__elg_ergon_thermalfaces_buildingdetails', $bData);
                    }
                    unset($item);  
                    $fData = new stdClass();
                    $idFaceElements = $input->get('idFaceElements', array(), 'ARRAY');
                    foreach($idFaceElements as $item)
                    {
                        $fData->idThermalFace = $id;
                        $fData->idFaceElement = $item;
                        $db->insertObject('#__elg_ergon_thermalfaces_faceelements', $fData);
                    }
                    unset($item);
                    $sData = new stdClass();
                    $idScaffoldings = $input->get('idScaffoldings', array(), 'ARRAY');
                    foreach($idScaffoldings as $item)
                    {
                        $sData->idThermalFace = $id;
                        $sData->idScaffolding = $item;
                        $db->insertObject('#__elg_ergon_thermalfaces_scaffoldings', $sData);
                    }
                    unset($item);
                    
              //hipsometries
                    
               //$db = $this->getDb();
               $hypsometries = new stdClass();
               $hypsometries->idProjectState = $this->tables['datathermalfaces']->idProjectState;
               
               
               $hypsometries->idHypsometryType = 7;
               $hypsometries->values = $this->data->hypsometries->measurementArea;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementArea;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 8;
               $hypsometries->values = $this->data->hypsometries->measurementFrameMeters;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementFrameMeters;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 9;
               $hypsometries->values = $this->data->hypsometries->measurementCornerStuff;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementCornerStuff;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 10;
               $hypsometries->values = $this->data->hypsometries->measurementSkoties;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementSkoties;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 11;
               $hypsometries->values = $this->data->hypsometries->measurmentKornizes;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurmentKornizes;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 12;
               $hypsometries->values = $this->data->hypsometries->measurementBoxesPipes;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementBoxesPipes;
               utils::storeHypsometries($db, $hypsometries);
               
                $hypsometries->idHypsometryType = 13;
               $hypsometries->values = $this->data->hypsometries->measurementLampades;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementLampades;
               utils::storeHypsometries($db, $hypsometries);
               }
           }
       }
       
    }
}
?>