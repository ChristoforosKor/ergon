<?php
/**
 * @copyright (c) 2015, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_SITE . '/components/com_elgergon/models/modelsavestep.php';
 /**
  * Data lamp save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataLampEditSave extends ModelSaveStep
 { 
    function setState(JRegistry $state) {
       parent::setState($state);   
       DataUtils::setDataFooter($this->tables['datalamp'], $this->data->datafooter);
       if ($this -> tables['datalamp'] -> idMerchantType == 0):
           $this -> tables['datalamp'] -> idMerchantType = null;
       endif;
       $res = $this->tables['datalamp']->store();
       $this -> deleteOld($this ->getDb(), $this -> tables['datalamp'] -> id);
       if(!$res) 
       {
           $state->set('errors', $this->tables['datalamp']->getErrors());
           JLog::add('Error data lamp', JLog::INFO, 'importer');
       }
       else 
       {
            $secs = (array) $this -> data -> datalampdetail -> sec;
            $idState =  $this->tables['datalamp'] -> id;
            $quantities =  json_decode(json_encode($this -> data -> datalampdetail -> quantity), true);
            $oldLamps = json_decode(json_encode($this -> data -> datalampdetail -> oldlamp), true);
            $newLamps = json_decode(json_encode($this -> data -> datalampdetail -> newlamp), true);
            $hoursPerDay = json_decode(json_encode($this -> data -> datalampdetail -> hourperday), true);
            $daysPerYear = json_decode(json_encode($this -> data -> datalampdetail -> dayperyear), true);
            $newLampsWatts = json_decode(json_encode($this -> data -> datalampdetail -> newlampwatt), true);
            $oldLampsWatts = json_decode(json_encode($this -> data -> datalampdetail -> oldlampwatt), true);
            foreach($secs as $key0 => $sec):                
                foreach($quantities[$key0] as $key => $item):
                    $this -> tables['datalampdetail'] -> id = null;
                    $this -> tables['datalampdetail'] -> idProjectStateLamp = $idState;
                    $this -> tables['datalampdetail'] -> areaSection = $sec;
                    $this -> tables['datalampdetail'] -> idAreaSection = $key0;
                    $this -> tables['datalampdetail'] -> oldLamp = $oldLamps[$key0][$key];
                    $this -> tables['datalampdetail'] -> idNewLamp = $newLamps[$key0][$key];
                    $this -> tables['datalampdetail'] -> hourperday = $hoursPerDay[$key0][$key];
                    $this -> tables['datalampdetail'] -> dayperyear = $daysPerYear[$key0][$key];
                    $this -> tables['datalampdetail'] -> newwatt = $newLampsWatts[$key0][$key];
                    $this -> tables['datalampdetail'] -> oldwatt = $oldLampsWatts[$key0][$key];
                    $this -> tables['datalampdetail'] -> quantity = $quantities[$key0][$key];
                    $this -> tables['datalampdetail'] -> store();
                endforeach;
                unset($item);             
            endforeach;
            unset($key0);
            unset($sec);
            $idProjectState = $this -> tables['datalamp'] -> idProjectState;
            $this -> tables['projectsstates'] -> id = $idProjectState;            
            $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);           
        }       
    }
    
    private function deleteOld($db, $idProjectState)
    {
        $db -> setQuery("delete from #__elg_ergon_projectstates_data_lamp_detail where idProjectStateLamp = $idProjectState") -> execute();
    }
    
   
}