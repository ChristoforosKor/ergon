<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
  require JPATH_SITE .'/components/com_elgergon/controllers/datatechnicianeditsave.php';
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerdatavatodomaEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
          $techValues = array(
            'measurementsHypsometriesOutside'=>array('STRING', '', array(),'hypsometries'),
            'measurementsHypsometriesInside'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementAreaOutside'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementAreaInside'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementPerimetricOutside'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementPerimetricInside'=> array('STRING', 0, array(), 'hypsometries'),
             
            'eqmeasurementsHypsometriesOutside'=>array('STRING', '', array(),'hypsometries'),
            'eqmeasurementsHypsometriesInside'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementAreaOutside'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementAreaInside'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementPerimetricOutside'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementPerimetricInside'=> array('STRING', 0, array(), 'hypsometries'),
             
            'neighbourWater'=> array('STRING', 0, array('nogreekaccent', 'trim', 'upper', 'singlespace'), 'datavatodoma'),
              
            'id'=> array('INT', 0, array(), 'datavatodoma'),
            'idProjectState'=> array('INT', 0, array(), 'datavatodoma'),
          
            'opticalArea'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'),
            'opticalHydraulic'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'),
            'pipeDig'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'),  
            'isBalconySlopeEnough'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'), 
            'isTileClean'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'),
            'isCurrentWater'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'), 
            'canNeighbourWater'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'),
            'isCurrent'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'),
            'canPressWashed'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'), 
            'canTow'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'), 
            'needLicenseCloseRoad'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'),
            'isInformCoverMarble'=> array('BOOLEAN', 0, array('nowhitespace'), 'datavatodoma'),
            //'antiVibrationMebrane'=> array('FLOAT', 0, array('nowhitespace'), 'datavatodoma'),
             'waterSupplyNo'=> array('FLOAT', 0, array(), 'datavatodoma'), 
            
            'pipeDigComments'=> array('STRING', '', array(), 'datavatodoma'),    
           
            'balconySlopeComments'=> array('STRING', '', array(), 'datavatodoma'), 
            
            'tileCleanComments'=> array('STRING', '', array(), 'datavatodoma'),
            
            //'currentWaterComments'=> array('STRING', '', array(), 'datavatodoma'),
           
           // 'neighbourWaterComments'=> array('STRING', '', array(), 'datavatodoma'),
           
           // 'pressWashComments'=> array('STRING', '', array(), 'datavatodoma'),
            
           // 'towComments'=> array('STRING', '', array(), 'datavatodoma'),
            
            //'licenseCloseRoadComments'=> array('STRING', '', array(), 'datavatodoma'),
          
           // 'informCoverMarbleComments'=> array('STRING', '', array(), 'datavatodoma'),
             
        );
         $this->submitedValues = array_merge($this->techDataCommon, $techValues);
        
    }
    
    protected function setRedirect()
    {
        
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectSate'] . '&typeview=' . str_replace('save', '', $this->basicData['controller']) , false);
        }
        else {

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datavatodoma&&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
?>
