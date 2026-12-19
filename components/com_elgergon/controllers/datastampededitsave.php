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
class ElgergonControllerDataStampedEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            $techValues = array(
            'measurementsHypsometries'=>array('STRING', '', array(),'hypsometries'),
            'areaSM'=> array('STRING', 0, array(), 'hypsometries'),
            'areaSMSub'=> array('STRING', 0, array(), 'hypsometries'),
            'moldMeters'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmeasurementsHypsometries'=>array('STRING', '', array(),'hypsometries'),
            'eqareaSM'=> array('STRING', 0, array(), 'hypsometries'),
            'eqareaSMSub'=> array('STRING', 0, array(), 'hypsometries'),
            'eqmoldMeters'=> array('STRING', 0, array(), 'hypsometries'),            
            'id'=> array('INT', 0, array(), 'datastamped'),
            'idProjectState'=> array('INT', 0, array(), 'datastamped'),            
            'opticalArea'=> array('BOOLEAN', 0, array(), 'datastamped'),
            'madeFromUs'=> array('BOOLEAN', 0, array(), 'datastamped'),
            'isWithPress'=> array('BOOLEAN', 0, array(), 'datastamped'),
            'needsStraight'=> array('BOOLEAN', 0, array(), 'datastamped'), 
            'isNeedConcreteStraigh'=> array('BOOLEAN', 0, array(), 'datastamped'), 
            'concreteNotOver6'=> array('BOOLEAN', 0, array(), 'datastamped'),
            'concreteNotOver10'=> array('BOOLEAN', 0, array(), 'datastamped'),    
            'concreteSideMoisture'=> array('BOOLEAN', '', array(), 'datastamped'),   
            'areObstaclesToCut'=> array('BOOLEAN', '', array(), 'datastamped'), 
            'doorObstacle'=> array('BOOLEAN', '', array(), 'datastamped'),
            'isCustomerInformed'=> array('BOOLEAN', '', array(), 'datastamped'),    
            'naylonCover'=> array('BOOLEAN', '', array(), 'datastamped'),   
            'isNaylonCoverInformed'=> array('BOOLEAN', '', array(), 'datastamped'),               
            'concreteCM'=> array('FLOAT', 0, array('nowhitespace'), 'datastamped'),    
            'externalPartnerOther'=> array('STRING', '', array('nogreekaccent', 'upper', 'trim', 'singlespace'), 'datastamped'),
            'idFloorType'=> array('INT', 0, array(), 'datastamped'),
            'areTilesGood'=> array('INT', 0, array(), 'datastamped'),
            'idProjectStepState'=>array('INT', 0, array(), 'projectsstates'),
            'stateComments'=> array('STRING', '', array('trim'), 'projectsstates')
                
               ,'construction_year' => ['INT', 0, [], 'datathermalcommon']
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

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datastamped&&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
            
        }
    }
}
?>
