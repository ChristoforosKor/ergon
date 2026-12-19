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
 
 class ElgergonModelDataThermalCheckEditSave extends ModelSaveStep //ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);   
        DataUtils::setDataFooter($this->tables['datathermalcheck'], $this->data->datafooter);
  
        $res = $this->tables['datathermalcheck']->store();        
        if(!$res) 
        {
            $state->set('errors', $this->tables['datathermalcheck']->getErrors(), $state);
        }
        else
        {
              
           $idProjectState = $this->tables['datathermalcheck']->idProjectState;
           $this->tables['projectsstates']->id = $idProjectState;
           $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);
           
           //$idProjectState = $this->tables['projectsstates']->id;
           if($idProjectState > 0)
           {
              $db = $this->getDb();
              $query = $db->getQuery(true);
              $db->setQuery($query);
             
              
              
           }
       }
       
    }
}