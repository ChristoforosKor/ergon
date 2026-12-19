<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_SITE . '/components/com_elgergon/models/modelsavestep.php';
 /**
  * Data dry asphaltic save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataDryAsphalticEditSave extends ModelSaveStep //ModelSave
 { 
    function setState(JRegistry $state) {
       parent::setState($state);   
        
        if($this->tables['datadryasphaltic']->idBuildPerimetricMaterial == 4)
        {
           if(trim($this->data->datadryasphaltic->buildPerimetricMaterialOther) !=  '')
           {
               $jt = JTable::getInstance("BuildingMaterials",'Table');
               $values = array(
                    array("buildingMaterial", $this->data->datadryasphaltic->buildPerimetricMaterialOther,array('nogreekaccent', 'upper', 'trim', 'singlespaces')),
                    array("idProjectType", 1,array())
                );
           }
            
           $idBM= CommonUtils::insertNewValue($jt, $values );
           if($idBM > 0)
           {
            $this->tables['datadryasphaltic']->idBuildPerimetricMaterial = $idBM;
           }
       }
       DataUtils::setDataFooter($this->tables['datadryasphaltic'], $this->data->datafooter);
       $res = $this->tables['datadryasphaltic']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['datadryasphaltic']->getErrors());
            JLog::add('Error string datadryasphaltic data', JLog::INFO, 'importer');
       }
       else 
       {
            $idProjectState = $this->tables['datadryasphaltic']->idProjectState;
            $this->tables['projectsstates']->id = $idProjectState;
           
            $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);
            $db = $this->getDb();
               $hypsometries = new stdClass();
               $hypsometries->idProjectState = $idProjectState;
               
               $hypsometries->idHypsometryType = 17;
               $hypsometries->values = $this->data->hypsometries->measurementsarea;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementsarea;
               utils::storeHypsometries($db, $hypsometries);
               
               
               $hypsometries->idHypsometryType = 19;
               $hypsometries->values = $this->data->hypsometries->measuremetnshypsometries;
               $hypsometries->equation = $this->data->hypsometries->eqmeasuremetnshypsometries;
               utils::storeHypsometries($db, $hypsometries);
                              
               $hypsometries->idHypsometryType = 21;
               $hypsometries->values = $this->data->hypsometries->measurementsPerimeter;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementsPerimeter;
               utils::storeHypsometries($db, $hypsometries);
       }
       
    }
}