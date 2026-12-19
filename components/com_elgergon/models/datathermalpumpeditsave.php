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
 
 class ElgergonModelDataThermalPumpEditSave extends ModelSaveStep //ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);   
        DataUtils::setDataFooter($this->tables['datathermalpump'], $this -> data -> datafooter );
        $pricetype = explode('_', $this -> tables['datathermalpump'] -> price_id);
        $this -> tables['datathermalpump'] -> price_id = $pricetype[0];
        $this -> tables['datathermalpump'] -> type_id = $pricetype[1];
       $res = $this->tables['datathermalpump']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['datathermalpump']->getErrors(), $state);
       }
       else
       {
           $idProjectState = $this->tables['datathermalpump']->idProjectState;
           $this->tables['projectsstates']->id = $idProjectState;         
           
           $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);
              DataUtils::saveThermlaData( $this->tables['datathermalcommon'], $this -> tables['datathermalpump'] -> idProjectState, $this -> data -> datathermalcommon );
           
       }
       
    }
}