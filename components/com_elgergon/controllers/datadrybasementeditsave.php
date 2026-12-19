<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/controllers/datatechnicianeditsave.php';
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerDataDryBasementEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
           $techValues = array(
            'measurementsadd'=>array('STRING', '', array(),'hypsometries'),
            'eqmeasurementsadd'=>array('STRING', '', array(),'hypsometries'),
            'id'=> array('INT', 0, array(), 'datadrybasement'),
            'idProjectState'=> array('INT', 0, array(), 'datadrybasement'),
            'idInsolationType'=> array('INT', 0, array(), 'datadrybasement'),
            'idBuildingMaterial'=> array('INT', 0, array(), 'datadrybasement'),
            'idThermalOrganisation'=> array('INT', 0, array(), 'datadrybasement'),
            'idConcreteState'=> array('INT', 0, array(), 'datadrybasement'),  
            'opticalArea'=> array('BOOLEAN', 0, array(), 'datadrybasement'),
            'isThermalStudies'=> array('BOOLEAN', 0, array(), 'datadrybasement'),
            'isDigged'=> array('BOOLEAN', 0, array(), 'datadrybasement'),
            'isDelivered'=> array('BOOLEAN', 0, array(), 'datadrybasement'),
            'areMetalsCut'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),
            'needsMoreDig'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),
            'areInTube'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),
            'arePlasters'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),
            'isJoint'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),
            'areTubesTouch'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),  
            'isInLadder'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),  
             'digDepth'=> array('FLOAT', 0, array(), 'datadrybasement'),  
            'moreDigDepth'=> array('FLOAT', 0, array(), 'datadrybasement'),  
            'jointDepth'=> array('FLOAT', 0, array(), 'datadrybasement'),
            'concreteNormMeters'=> array('FLOAT', 0, array(), 'datadrybasement'),  
            'idBuildingMaterialOther'=> array('STRING', '', array('nogreekaccent','trim','upper'), 'datadrybasement'),
            'isJointComments'=> array('STRING', '', array(), 'datadrybasement'),
            'areJoints'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),
            'areJointsComments'=> array('STRING', '', array(), 'datadrybasement'),
            'isConcreteGood'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),
            'isConcreteGoodComments'=> array('STRING', '', array(), 'datadrybasement'),
            'areSpecialPoints'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),
            'areSpecialPointsComments'=> array('STRING', '', array(), 'datadrybasement'),
            'isWithBricks'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),
            'isWithBricksComments'=> array('STRING', '', array(), 'datadrybasement'),
            'isLevel0Good'=> array('BOOLEAN', 0, array('nowhitespace'), 'datadrybasement'),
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

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datadrybasement&&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
?>
