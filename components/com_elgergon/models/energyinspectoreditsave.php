<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
 require 'datautils.php';
 /**
  * Energy inspector save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelEnergyInspectorEditSave extends ModelSave
 { 
    function setState(JRegistry $state) {
       parent::setState($state); 
       $res = $this->tables['energyinspector']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['energyinpsector']->getErrors());
       }
       else
       {
           $results = new stdClass();
           $results->id = $this->tables['energyinspector']->id;
           $results->idRegistry = $this->tables['energyinspector']->idRegistry;
           $results->inspectorName = $this->tables['energyinspector']->inspectorName;
           $results->inspectorAddress = $this->tables['energyinspector']->inspectorAddress;
           $results->inspectorPhone = $this->tables['energyinspector']->inspectorPhone;
           $results->inspectorEmail = $this->tables['energyinspector']->inspectorEmail;
           $results->licenceBuildings = $this->tables['energyinspector']->licenceBuildings;
           $results->licenceBoiler = $this->tables['energyinspector']->licenceBoiler;
           $results->licenceClima = $this->tables['energyinspector']->licenceClima;
           $results->isBasedHere = $this->tables['energyinspector']->isBasedHere;
           $results->idCounty = $this->tables['energyinspector']->idCounty;
       }
            
       $state->set('results', $results);
       parent::setState($state); 
    }
    
    
}
?>