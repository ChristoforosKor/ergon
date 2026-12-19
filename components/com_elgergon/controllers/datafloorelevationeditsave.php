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
class ElgergonControllerDataFloorElevationEditSave extends ElgergonControllerDataTechnicianEditSave{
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
              
            'neighbourWater'=> array('STRING', 0, array('nogreekaccent', 'trim', 'upper', 'singlespace'), 'datafloorelevation'),
              
            'id'=> array('INT', 0, array(), 'datafloorelevation'),
            'idProjectState'=> array('INT', 0, array(), 'datafloorelevation'),
          
            'opticalArea'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'),
            'opticalHydraulic'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'),
            'pipeDig'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'),  
            'isBalconySlopeEnough'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'), 
            'isTileClean'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'),
            'isCurrentWater'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'), 
            'canNeighbourWater'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'),
            'isCurrent'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'),
            'canPressWashed'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'), 
            'canTow'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'), 
            'needLicenseCloseRoad'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'),
            'isInformCoverMarble'=> array('BOOLEAN', 0, array('nowhitespace'), 'datafloorelevation'),
            'waterSupplyNo'=> array('FLOAT', 0, array(), 'datafloorelevation'), 
            'pipeDigComments'=> array('STRING', '', array(), 'datafloorelevation'),    
            'balconySlopeComments'=> array('STRING', '', array(), 'datafloorelevation'), 
            'tileCleanComments'=> array('STRING', '', array(), 'datafloorelevation'),
            'stateComments'=> array('STRING', '', array('trim'), 'projectsstates'),
            'idProjectStepState'=>array('INT', 0, array(), 'projectsstates')
              
              ,   'construction_year' => ['INT', 0, [], 'datathermalcommon']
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

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datafloorelevation&&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
?>
