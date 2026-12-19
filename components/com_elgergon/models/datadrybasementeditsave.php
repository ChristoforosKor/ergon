<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
// require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
// require 'datautils.php';
require_once JPATH_SITE . '/components/com_elgergon/models/modelsavestep.php';
 /**
  * Data stamped floor save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataDryBasementEditSave extends ModelSaveStep
 { 
    function setState(JRegistry $state) {
       parent::setState($state);   
        $jt = JTable::getInstance("BuildingMaterials",'Table');
        $ov = trim($this->tables['datadrybasement']->idBuildingMaterialOther); 
        if( $ov != '' && $this->tables['datadrybasement']->idBuildingMaterial == 6)
        {
           $values = array(
               array("buildingMaterial", $ov,array('nogreekaccent', 'upper', 'trim', 'singlespaces')),
               array("idProjectType", 4,array())
           );
           $idBuildingMaterial= CommonUtils::insertNewValue($jt, $values );
           if($idBuildingMaterial > 0)
           {
            $this->tables['datadrybasement']->idBuildingMaterial= $idBuildingMaterial;
           }
       }
       DataUtils::setDataFooter($this->tables['datadrybasement'], $this->data->datafooter);
       $res = $this->tables['datadrybasement']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['datadrybasement']->getErrors());
       }
       else 
       {
           $idProjectState = $state->get('idProjectState');

           $this->tables['projectsstates']->id = $this->tables['datadrybasement']->idProjectState;
          
           $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);
           if(!$res)
           {
               $state->set('errors', $this->tables['projectsstates']->getErrors());
           }
           else
           {
               $db = $this->getDb();
               $query = $db->getQuery(true);
               $query->delete('#__elg_ergon_projectstates_hypsometries')->where('idProjectState=' . $idProjectState);
               $db->setQuery($query);
               $db->execute();
 
               
               $hypsometries = new stdClass();
               $hypsometries->idProjectState = $this->tables['datadrybasement']->idProjectState;
                              
               $hypsometries->idHypsometryType = 14;
               $hypsometries->values = $this->data->hypsometries->measurementsadd;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementsadd;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 15;
               $hypsometries->values = $this->data->hypsometries->measurementssubstract;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurementssubstract;
               utils::storeHypsometries($db, $hypsometries);
               
               
             
           }
       }
       
    }
}
?>