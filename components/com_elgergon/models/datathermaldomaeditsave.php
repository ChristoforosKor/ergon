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
  * Data thermal doma save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataThermalDomaEditSave extends ModelSaveStep
 { 
    function setState(JRegistry $state) {
       parent::setState($state); 
       
        if($this->tables['datathermaldoma']->idBuildPerimetricMaterial == 4)
        {
           if(trim($this->tables['datathermaldoma']->buildPerimetricMaterialOther) !=  '')
           {
               $jt = JTable::getInstance("BuildingMaterials",'Table');
               $values = array(
                    array("buildingMaterial", $this->tables['datathermaldoma']->buildPerimetricMaterialOther,array('nogreekaccent', 'upper', 'trim', 'singlespaces')),
                    array("idProjectType", 1,array())
                );
           }
            
           $idBM= CommonUtils::insertNewValue($jt, $values );
           if($idBM > 0)
           {
            $this->tables['datathermaldoma']->idBuildPerimetricMaterial = $idBM;
           }
       }     
      
       DataUtils::setDataFooter($this->tables['datathermaldoma'], $this->data->datafooter);
       $res = $this->tables['datathermaldoma']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['datathermaldoma']->getErrors());
       }
       else 
       {
           $idProjectState = $state->get('idProjectState');
           $this->tables['projectsstates']->id = $this->tables['datathermaldoma']->idProjectState;
           $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);
//           $this->tables['datathermalcommon'] -> delete ( $this -> tables['datathermaldoma'] -> idProjectState );
//           $this->tables['datathermalcommon'] -> bind ( $this -> data -> datathermalcommon  );
//           $this->tables['datathermalcommon'] -> projectstate_id =  $this -> tables['datathermaldoma'] -> idProjectState ;
//           $this->tables['datathermalcommon']  -> insertWithUniqueKey();
           DataUtils::saveThermlaData( $this->tables['datathermalcommon'], $this -> tables['datathermaldoma'] -> idProjectState, $this -> data -> datathermalcommon );
           if(!$res)
           {
               $state->set('errors', $this->tables['projectsstates']->getErrors());
           }
           else
           {
               $db = $this->getDb();
               $hypsometries = new stdClass();
               $hypsometries->idProjectState = $idProjectState;
               
               $hypsometries->idHypsometryType = 3;
               $hypsometries->values = $this->data->hypsometries->hypsometries;
               $hypsometries->equation = $this->data->hypsometries->eqhypsometries;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 4;
               $hypsometries->values = $this->data->hypsometries->dryHeight;
               $hypsometries->equation = $this->data->hypsometries->eqdryHeight;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 5;
               $hypsometries->values = $this->data->hypsometries->area;
               $hypsometries->equation = $this->data->hypsometries->eqarea;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 6;
               $hypsometries->values = $this->data->hypsometries->perimeter;
               $hypsometries->equation = $this->data->hypsometries->eqperimeter;
               utils::storeHypsometries($db, $hypsometries);
          }
       }
       
    }
}