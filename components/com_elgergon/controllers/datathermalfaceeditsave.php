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
class ElgergonControllerDataThermalFaceEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
          $techValues = array(
            
              
           
            'measurementArea'=>array('STRING', '', array(),'hypsometries'),
            'measurementFrameMeters'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementCornerStuff'=> array('STRING', 0, array(), 'hypsometries'),
            'measurementSkoties'=> array('STRING', 0, array(), 'hypsometries'),
            'measurmentKornizes'=> array('STRING', 0, array(), 'hypsometries'), 
            'measurementBoxesPipes'=> array('STRING', 0, array(), 'hypsometries'), 
            'measurementLampades'=> array('STRING', 0, array(), 'hypsometries'),   
              
            'eqmeasurementArea'=>array('STRING', '', array(),'hypsometries'),
            'eqmeasurementFrameMeters'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementCornerStuff'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementSkoties'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurmentKornizes'=> array('STRING', 0, array(), 'hypsometries'), 
            'eqmeasurementBoxesPipes'=> array('STRING', 0, array(), 'hypsometries'), 
            'eqmeasurementLampades'=> array('STRING', 0, array(), 'hypsometries'),
              
            'runningSupport'=> array('FLOAT', 0, array(), 'datathermalfaces'),
            'dryzone'=> array('FLOAT', 0, array(), 'datathermalfaces'),   
            'startdryzone'=> array('FLOAT', 0, array(), 'datathermalfaces'), 
            'frameThick'=> array('FLOAT', 0, array(), 'datathermalfaces'),    
            'scaffoldMeters'=> array('FLOAT', 0, array(), 'datathermalfaces'),
            'isPlasteForRip'=> array('FLOAT', 0, array(), 'datathermalfaces'),
            'isExtraInsulationNeeded'=> array('FLOAT', 0, array(), 'datathermalfaces'),
           //'areaClearMeters'=> array('FLOAT', '', array(), 'datathermalfaces'),  
              
              
            'id'=> array('INT', 0, array(), 'datathermalfaces'),
            'idFrameType'=> array('INT', 0, array(), 'datathermalfaces'),
            'idFillType'=> array('INT', 0, array(), 'datathermalfaces'),
            'idSatisfactionRank'=> array('INT', 0, array(), 'datathermalfaces'),
            'idSidePlasterCondition'=> array('INT', 0, array(), 'datathermalfaces'),
            'idVerticalCondition'=> array('INT', 0, array(), 'datathermalfaces'),
            'idRollPlacementType'=> array('INT', 0, array(), 'datathermalfaces'),  
            'idHighestPlaceWork'=>array('INT', 0, array(), 'datathermalfaces'),  
              
              'idProjectState'=> array('INT', 0, array(), 'datathermalfaces'),
           
            'idPadAbility'=> array('INT', 0, array('nowhitespace'), 'datathermalfaces'),
            'idFixationMethod'=> array('INT', 0, array('nowhitespace'), 'datathermalfaces'),
            'area'=> array('FLOAT', '', array(), 'datathermalfaces'),    
            'frameMeters'=> array('FLOAT', '', array(), 'datathermalfaces'),    
            'frameSeries'=> array('STRING', '', array('upper'), 'datathermalfaces'),   
              
           // 'cornerStuff'=> array('FLOAT', '', array(), 'datathermalfaces'),  
           // 'skoties'=> array('FLOAT', '', array(), 'datathermalfaces'),  
           // 'kornizes'=> array('FLOAT', '', array(), 'datathermalfaces'),  
           // 'boxespipes'=> array('FLOAT', '', array(), 'datathermalfaces'),   
             
         //   'balconyWorks'=> array('STRING', '', array(), 'datathermalfaces'), 
              
            'opticalArea'=> array('BOOLEAN', 0, array(), 'datathermalfaces'),
            'opticalThermal'=> array('BOOLEAN', 0, array('nowhitespace'), 'datathermalfaces'),
            'idSlopeDirection'=> array('INT', '', array(), 'datathermalfaces'),  
            'areMostMarbles'=> array('BOOLEAN', '', array(), 'datathermalfaces'), 
            'isCustomerInformed'=> array('BOOLEAN', '', array(), 'datathermalfaces'),  
            'isSidePlasterGood'=> array('BOOLEAN', '', array(), 'datathermalfaces'),  
            'isVerticalGood'=> array('BOOLEAN', '', array(), 'datathermalfaces'),  
            'needsScaffold'=> array('BOOLEAN', '', array(), 'datathermalfaces'),
            'isCustomerInformed2'=> array('BOOLEAN', '', array(), 'datathermalfaces'),
            'isCustomerInformed3'=> array('BOOLEAN', '', array(), 'datathermalfaces'),
            'isCustomerInformed4'=> array('BOOLEAN', '', array(), 'datathermalfaces'),
            'isBalconyWorksNeeded'=> array('BOOLEAN', 0, array(), 'datathermalfaces'),
            'isFaultFramePlaced'=> array('BOOLEAN', 0, array(), 'datathermalfaces'),
            
            'construction_year' => ['INT', 0, [], 'datathermalcommon']
              ,'power_provider_id' => ['STRING', 0, [], 'datathermalcommon']
               ,'gaz_provider_id' => ['STRING', 0, [], 'datathermalcommon']
               ,'heat_system_id' => ['STRING', 0, [], 'datathermalcommon']
               ,'cooling_system_id' => ['STRING', 0, [], 'datathermalcommon']
              
            ,'idProjectStepState'=>array('INT', 0, array(), 'projectsstates')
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

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datathermalface&&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
?>
