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
  * Project save model.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataGutterEditSave extends ModelSaveStep //ModelSave
 { 
    function setState(JRegistry $state) {
       parent::setState($state);   
       
       
        if($this->data->datagutters->idBrace == 0)
        {
           if(trim($this->data->datagutters->idBraceOther) !=  '')
           {
               $jt = JTable::getInstance("Braces",'Table');
               $values = array(
                    array("brace", $this->data->datagutters->idBraceOther,array('nogreekaccent', 'upper', 'trim', 'singlespaces')));
           
               $idNV= CommonUtils::insertNewValue($jt, $values );
               $this->tables['datagutters']->idBrace = $idNV;
           }
           
       }
       
       if($this->data->datagutters->idGutterFutureProblems == 0)
        {
           if(trim($this->data->datagutters->gutterFutureProblemsOther) !=  '')
           {
               $jt = JTable::getInstance("FutureProblems","Table");
               $values = array(
                    array("gutterFutureProblem", $this->data->datagutters->gutterFutureProblemsOther,array('nogreekaccent', 'upper', 'trim', 'singlespaces')));
           
               $idNV= CommonUtils::insertNewValue($jt, $values );
               $this->tables['datagutters']->idGutterFutureProblems = $idNV;
           }
       }
       
       
       DataUtils::setDataFooter($this->tables['datagutters'], $this->data->datafooter);
       $res = $this->tables['datagutters']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['datagutters']->getErrors(), $state);
       }
       else
       {
           $idProjectState = $this->tables['datagutters']->idProjectState;
           $this->tables['projectsstates']->id = $idProjectState;
           
          
           $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);
           
           //$idProjectState = $this->tables['projectsstates']->id;
           if($idProjectState > 0)
           {
              $db = $this->getDb();
              $query = $db->getQuery(true);
              $db->setQuery($query);
              $query->delete('#__elg_ergon_projectsstates_obstacles')->where('idProjectState=' . $idProjectState);
              $db->execute();
              $aData = new stdClass();
              $av = $this->data->datagutters->idGutterObstacle;
              foreach($av as $item)
              {
                  if($item == 0)
                  {
                        if(trim($this->data->datagutters->gutterObstacleOther) !=  '')
                        {
                            $jt = JTable::getInstance("ProjectObstacles","Table");
                            $values = array(
                                 array("gutterObstacle", $this->data->datagutters->gutterObstacleOther,array('nogreekaccent', 'upper', 'trim', 'singlespaces')));
                        
                            $idNV= CommonUtils::insertNewValue($jt, $values );
                            $item = $idNV;
                        }
                        
                  }
                  if($item > 0)
                  {
                    $aData->idObstacle = $item;
                    $aData->idProjectState = $idProjectState;
                    $db->insertObject('#__elg_ergon_projectsstates_obstacles', $aData);
                  }
              }
              unset($item); 
              
               //hipsometries
               //$db = $this->getDb();
               $hypsometries = new stdClass();
               $hypsometries->idProjectState = $idProjectState;
               
             
               $hypsometries->idHypsometryType = 16;
               $hypsometries->values = $this->data->hypsometries->measurements;
               $hypsometries->equation = $this->data->hypsometries->eqmeasurements;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 32;
               $hypsometries->values = $this->data->hypsometries->downloadMeters;
               $hypsometries->equation = $this->data->hypsometries->eqdownloadMeters;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 33;
               $hypsometries->values = $this->data->hypsometries->corners;
               $hypsometries->equation = $this->data->hypsometries->eqcorners;
               utils::storeHypsometries($db, $hypsometries);
               
               $hypsometries->idHypsometryType = 34;
               $hypsometries->values = $this->data->hypsometries->corners45;
               $hypsometries->equation = $this->data->hypsometries->eqcorners45;
               utils::storeHypsometries($db, $hypsometries);
           }
       }
       
    }
}
?>