<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_SITE .'/components/com_elgergon/controllers/datatechnicianeditsave.php';
 
 /**
  * elgergon controller that saves thermal doma's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerDataThermalDomaEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
          $techValues = array(
            'hypsometries'=>array('STRING', '', array(),'hypsometries'),
            'area'=> array('STRING', 0, array(), 'hypsometries'),
            'perimeter'=> array('STRING', 0, array(), 'hypsometries'),
            'dryHeight'=> array('STRING', 0, array(), 'hypsometries'),
            
            'eqhypsometries'=>array('STRING', '', array(),'hypsometries'),
            'eqarea'=> array('STRING', 0, array(), 'hypsometries'),
            'eqperimeter'=> array('STRING', 0, array(), 'hypsometries'),
            'eqdryHeight'=> array('STRING', 0, array(), 'hypsometries'),
              
            'id'=> array('INT', 0, array(), 'datathermaldoma'),
            'idProjectState'=> array('INT', 0, array(), 'datathermaldoma'),
            
            'totalArea'=> array('FLOAT', 0, array(), 'datathermaldoma'),
            'domaHeight'=> array('FLOAT', 0, array(), 'datathermaldoma'),
            'badplaster'=> array('FLOAT', 0, array(), 'datathermaldoma'),
            'oilPerYear'=>array('FLOAT', '', array(), 'datathermaldoma'),
            'electricityPerYear'=>array('FLOAT', '', array(), 'datathermaldoma'),
            'totalFrameNumber'=>array('INT', '', array(), 'datathermaldoma'),
            'totalFrameArea'=>array('FLOAT', '', array(), 'datathermaldoma'),
            'mechanicSupportSize'=>array('FLOAT', '', array(), 'datathermaldoma'),
            'plasterMeters'=>array('FLOAT', '', array(), 'datathermaldoma'),  
            'buildPerimetricHeight'=>array('FLOAT', '', array(), 'datathermaldoma'),  
            'pillarsMeters'=>array('FLOAT', '', array(), 'datathermaldoma'),  
            'marbleFillMeters'=>array('FLOAT', '', array(), 'datathermaldoma'),  
            'roughplaster'=>array('FLOAT', '', array(), 'datathermaldoma'),   
            'joinInsulation'=>array('FLOAT', '', array(), 'datathermaldoma'), 
            'waterSupplyNo'=>array('FLOAT', '', array(), 'datathermaldoma'), 
              
              
            'buildingJoints'=> array('INT', false, array(), 'datathermaldoma'),
            'solarBoiler'=> array('INT', false, array(), 'datathermaldoma'),
            'solarBoiler'=> array('INT', false, array(), 'datathermaldoma'),
            'airDuct'=> array('INT', 0, array(), 'datathermaldoma'),
            'pillar'=> array('INT', 0, array(), 'datathermaldoma'),
            'climatistic'=> array('INT', 0, array(), 'datathermaldoma'),
            'antenna'=> array('INT', 0, array(), 'datathermaldoma'),
            'photovoltaic'=> array('INT', 0, array(), 'datathermaldoma'),
            'chimney'=> array('INT', 0, array(), 'datathermaldoma'),  
            'metalbars'=> array('INT', 0, array(), 'datathermaldoma'),  
            'cables'=> array('INT', 0, array(), 'datathermaldoma'),
            'web'=> array('INT', 0, array(), 'datathermaldoma'),  
            'idMediaLift'=> array('INT', 0, array(), 'datathermaldoma'),  
            'gutterF1'=> array('INT', 0, array(), 'datathermaldoma'), 
            'gutterF2'=> array('INT', 0, array(), 'datathermaldoma'),
            'gutterF3'=> array('INT', 0, array(), 'datathermaldoma'),
            'idBuildPerimetricMaterial'=> array('INT', 0, array(), 'datathermaldoma'),
            'idFrameType'=> array('INT', 0, array(), 'datathermaldoma'),
            'idGlassType'=> array('INT', 0, array(), 'datathermaldoma'),
         
            'stateComments'=> array('STRING', '', array('trim'), 'projectsstates'),
            'gutterPC1'=> array('STRING', '', array('upper','trim'), 'datathermaldoma'),
            'gutterPC2'=> array('STRING', '', array('upper','trim'), 'datathermaldoma'),
            'gutterPC3'=> array('STRING', '', array('upper','trim'), 'datathermaldoma'),
           
            'neighborName'=>array('STRING', '', array('nogreekaccent','upper', 'trim'), 'datathermaldoma'),  
        
            'frameType'=>array('STRING', '', array('nowhitespace', 'upper'), 'datathermaldoma'),  
             'buildPerimetricMaterialOther'=>array('STRING', '', array('nogreekaccent','upper', 'trim'), 'datathermaldoma'),  
              
              
            'isAlreadyThermal'=>array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areEpoxic'=>array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areCables'=>array('BOOLEAN', false, array(), 'datathermaldoma'),
            'canWash'=>array('BOOLEAN', false, array(), 'datathermaldoma'),
            'canTow'=>array('BOOLEAN',false, array(), 'datathermaldoma'),
            'needsLicense'=>array('BOOLEAN', false, array(), 'datathermaldoma'),
            'isPhotoVoltPrediction'=>array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areFramesRecent'=>array('BOOLEAN', false, array(), 'datathermaldoma'),
             'isSolarBoiler'=>array('BOOLEAN', false, array(), 'datathermaldoma'),
             'burnerPower'=>array('BOOLEAN', false, array(), 'datathermaldoma'),
             'isGenericPhotos'=>array('BOOLEAN', false, array(), 'datathermaldoma'),
              'opticalArea'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'opticalThermal'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'hasPlacesMoistMeter'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'isAlreadyDry'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'needsAlreayRip'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areEnoughSlopes'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'isMoisture'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areGuttersEnough'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'needsLeads'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'needsBuildPerimetric'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'needsPlaster'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areObstacles'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areObstaclesInsulation'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areMetalsForCut'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areMetalForEnclose'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'arePillars'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areSideBuildings'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'needsDomaInsulation'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'needsDomaInsulation'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'needsMechanicSupport'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
         
            'needsMarbleFill'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'areMarbleLadders'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'gutterType1'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'gutterType2'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'gutterType3'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
            'needsAlreadyRip'=> array('BOOLEAN', false, array(), 'datathermaldoma'),
              
                  'construction_year' => ['INT', 0, [], 'datathermalcommon']
              ,'power_provider_id' => ['STRING', 0, [], 'datathermalcommon']
               ,'gaz_provider_id' => ['STRING', 0, [], 'datathermalcommon']
               ,'heat_system_id' => ['STRING', 0, [], 'datathermalcommon']
               ,'cooling_system_id' => ['STRING', 0, [], 'datathermalcommon']
             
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

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datathermaldoma&&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
?>
