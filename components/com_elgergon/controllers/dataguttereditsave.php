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
  * @package e-logism.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerDataGutterEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
           
            $techValues = array(
            
            'measurements'=>array('STRING', '', array(),'hypsometries'),
            'downloadMeters'=> array('STRING', '', array(), 'hypsometries'),
            'corners'=> array('STRING', '', array(), 'hypsometries'),
            'corners45'=> array('STRING', '', array(), 'hypsometries'),
            'eqmeasurements'=>array('STRING', '', array(),'hypsometries'),
            'eqdownloadMeters'=> array('STRING', '', array(), 'hypsometries'),
            'eqcorners'=> array('STRING', '', array(), 'hypsometries'),
            'eqcorners45'=> array('STRING', '', array(), 'hypsometries'),                
            'id'=> array('INT', 0, array(), 'datagutters'),
            'idProjectState'=> array('INT', 0, array(), 'datagutters'),
            'idBrace'=> array('INT', 0, array(), 'datagutters'),
            'idSlopeEnough'=> array('INT', 0, array(), 'datagutters'),
            'idDereOptions'=> array('INT', 0, array(), 'datagutters'),
            'idGutterFutureProblems'=> array('INT', 0, array(), 'datagutters'),
            'gutterLength'=> array('INT', 0, array('nowhitespace'), 'datagutters'),               
            'opticalArea'=> array('BOOLEAN', 0, array(), 'datagutters'),
            'needsScaffolding'=> array('BOOLEAN', 0, array(), 'datagutters'), 
            'needsDownloads'=> array('BOOLEAN', 0, array(), 'datagutters'), 
            'needsOldRip'=> array('BOOLEAN', 0, array(), 'datagutters'),
            'areTilesGood'=> array('BOOLEAN', 0, array(), 'datagutters'),
            'futureProblems'=> array('BOOLEAN', 0, array(), 'datagutters'),
            'areExistingObstacles'=> array('BOOLEAN', 0, array(), 'datagutters'),    
            'isMembraneInGutter'=> array('BOOLEAN', 0, array(), 'datagutters'), 
            'areDereWaters'=> array('BOOLEAN', 0, array(), 'datagutters'),               
            'downloadPieces'=> array('FLOAT', 0, array('nowhitespace'), 'datagutters'),
            'buildingHeight'=> array('FLOAT', 0, array('nowhitespace'), 'datagutters'),
            'scaffoldingSize'=> array('BOOLEAN', 0, array(), 'datagutters'),
            'futureProblemsComments'=> array('STRING', '', array('trim'), 'datagutters'),
            'idBraceOther'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespace'), 'datagutters'), 
            'gutterFutureProblemsOther'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespace'), 'datagutters'), 
            'gutterObstacleOther'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespace'), 'datagutters'), 
            'technicianComments'=> array('STRING', '', array('trim'), 'datagutters'), 
            'idNextStep'=>array('INT', 0, array(), 'projectsstates'),
            'idProjectStepState'=>array('INT', 0, array(), 'projectsstates'),
            'idGutterObstacle'=>array('ARRAY', 0, array(), 'datagutters'),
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

            $this->redirectUrl = JRoute::_('?option=' . $this->basicData['option'] . '&view=project&id=' . $state->get('idProject'), false);
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datagutter&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
?>
