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
class ElgergonControllerDataLampEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
        parent::__construct($input, $app);
        $techValues = [
            'id'=> array('INT', 0, array(), 'datalamp'),
            'idProjectState'=> array('INT', 0, array(), 'datalamp'),
            'idProjectStepState'=>array('INT', 0, array(), 'projectsstates'),
            'sec' => ['ARRAY', [], [], 'datalampdetail'],
            'oldlamp' => ['ARRAY', [], [], 'datalampdetail'],
            'newlamp' => ['ARRAY', [], [], 'datalampdetail'],
            'oldlampwatt' => ['ARRAY', [], [], 'datalampdetail'],
            'newlampwatt' => ['ARRAY', [], [], 'datalampdetail'],
            'hourperday' => ['ARRAY', [], [], 'datalampdetail'],
            'dayperyear' => ['ARRAY', [], [], 'datalampdetail'],
            'quantity' => ['ARRAY', [], [], 'datalampdetail'],
            'wattCost' => ['FLOAT', 0, 0, 'datalamp'],
            'idPowerCompany' => ['INT', 0, 0, 'datalamp'],
            'idPowerType' => ['INT', 0, 0, 'datalamp'],
            'idMerchantType' => ['INT', 0, 0, 'datalamp'],
            'stateComments'=> ['STRING', '', array('trim'), 'projectsstates']
        ];
        $this -> submitedValues = array_merge($this->techDataCommon, $techValues);   
       
        //$session->get($key, null, $sessionNamespace);
        //$this->session, $this->sessionNamespace
        $this->session->set('oldlamp', null, $this->sessionNamespace);
        $this->session->set('newlamp', null, $this->sessionNamespace);
        $this->session->set('oldlampwatt', null, $this->sessionNamespace);
        $this->session->set('newlampwatt', null, $this->sessionNamespace);
        $this->session->set('hourperday', null, $this->sessionNamespace);
        $this->session->set('dayperyear', null, $this->sessionNamespace);
        $this->session->set('quantity', null, $this->sessionNamespace);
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

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datalamp&&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
        }
    }
}
