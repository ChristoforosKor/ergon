<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
   require JPATH_SITE .'/components/com_elgergon/controllers/datatechnicianeditsave.php';
 
 /**
  * elgergon controller that saves dry asphaltic's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerDataDryAsphalticEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
          $techValues = array(
            
            'measurementsarea'=>array('STRING', '', array(),'hypsometries'),
            'measuremetnsareasubt'=> array('STRING', 0, array(), 'hypsometries'),
            'measuremetnshypsometries'=> array('STRING', 0, array(), 'hypsometries'),
            'mesuremetnsdryHeight'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementsPerimeter'=> array('STRING', 0, array(), 'hypsometries'),
            
            'eqmeasurementsarea'=>array('STRING', '', array(),'hypsometries'),
            'eqmeasuremetnsareasubt'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasuremetnshypsometries'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmesuremetnsdryHeight'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementsPerimeter'=> array('STRING', 0, array(), 'hypsometries'),
             
            'neighborName'=> array('STRING', '', array('nogreekaccent', 'upper', 'trim', 'singlespace'), 'datadryasphaltic'),
            'buildPerimetricMaterialOther'=> array('STRING', '', array('nogreekaccent', 'upper', 'trim', 'singlespace'), 'datadryasphaltic'),
              
            'id'=> array('INT', 0, array(), 'datadryasphaltic'),
            'idProjectState'=> array('INT', 0, array(), 'datadryasphaltic'),
            
            'area'=> array('FLOAT', 0, array(), 'datadryasphaltic'),
            'perimeter'=> array('FLOAT', 0, array(), 'datadryasphaltic'),
            'dryHeight'=> array('FLOAT', 0, array(), 'datadryasphaltic'),
            'totalArea'=> array('FLOAT', 0, array(), 'datadryasphaltic'),
            'domaHeight'=> array('FLOAT', 0, array(), 'datadryasphaltic'),
            'badplaster'=> array('FLOAT', 0, array(), 'datadryasphaltic'),
            'mechanicSupportSize'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
            'gutterPC1'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
            'gutterPC2'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
            'gutterPC3'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
            'plasterMeters'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
            'pillarsMeters'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
            'marbleFillMeters'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
            'joinInsulation'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
            'waterSupplyNo'=>array('FLOAT', 0, array(), 'datadryasphaltic'), 
            'isNeighborWater'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
            'isCurrent'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
             'buildPerimetricHeight'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
             'roughplaster'=>array('FLOAT', 0, array(), 'datadryasphaltic'),
             
              
            'buildingJoints'=> array('INT', false, array(), 'datadryasphaltic'),
            'solarBoiler'=> array('INT', false, array(), 'datadryasphaltic'),
            'solarBoiler'=> array('INT', false, array(), 'datadryasphaltic'),
            'airDuct'=> array('INT', 0, array(), 'datadryasphaltic'),
            'pillar'=> array('INT', 0, array(), 'datadryasphaltic'),
            'climatistic'=> array('INT', 0, array(), 'datadryasphaltic'),
            'antenna'=> array('INT', 0, array(), 'datadryasphaltic'),
            'photovoltaic'=> array('INT', 0, array(), 'datadryasphaltic'),
            'chimney'=> array('INT', 0, array(), 'datadryasphaltic'),  
            'metalbars'=> array('INT', 0, array(), 'datadryasphaltic'),  
            'cables'=> array('INT', 0, array(), 'datadryasphaltic'),
            'web'=> array('INT', 0, array(), 'datadryasphaltic'),  
            'idMediaLift'=> array('INT', 0, array(), 'datadryasphaltic'),  
            'gutterF1'=> array('INT', 0, array(), 'datadryasphaltic'),
            'gutterF2'=> array('INT', 0, array(), 'datadryasphaltic'),
            'gutterF3'=> array('INT', 0, array(), 'datadryasphaltic'),
            'idBuildPerimetricMaterial'=> array('INT', 0, array(), 'datadryasphaltic'),
              
              
            'opticalArea'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'opticalThermal'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'hasPlacesMoistMeter'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'isAlreadyDry'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'needsAlreadyRip'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'needsMechanicSupport'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),  
            'gutterType1'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),  
            'gutterType2'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'gutterType3'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'areEnoughSlopes'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'isMoisture'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'areGuttersEnough'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'needsLeads'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'needsBuildPerimetric'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'needsPlaster'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'areObstacles'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'areObstaclesInsulation'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'areMetalsForCut'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'arePillars'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'areSideBuildings'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'needsDomaInsulation'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'areCables'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'needsTileRip'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'needsMarbleFill'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'areMarbleLadders'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'isWater'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'canWash'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'isPhotoVoltPrediction'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),
            'genericPhotos'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),  
            'areEpoxic'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),  
            'isGenericPhotos'=> array('BOOLEAN', false, array(), 'datadryasphaltic'),    
            'idProjectStepState'=>array('INT', 0, array(), 'projectsstates'),
            'stateComments'=> array('STRING', '', array('trim'), 'projectsstates')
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

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datadryasphaltic&&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
?>
