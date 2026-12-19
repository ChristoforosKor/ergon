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
class ElgergonControllerDataWholeSalesEditSave extends ElgergonControllerDataTechnicianEditSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
           
            $techValues = array(
                      
            'id'=> array('INT', 0, array(), 'datawholesales'),
            'idProjectState'=> array('INT', 0, array(), 'datawholesales'),
            'idResult' => array('INT', 0, array(), 'projectsstates'),
            'technicianComments'=> array('STRING', '', array('trim'), 'datawholesales'), 
            'idNextStep'=>array('INT', 0, array(), 'projectsstates'),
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
        if($hasErrors) :
                $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectSate'] . '&typeview=' . str_replace('save', '', $this->basicData['controller']) , false);
        else:
              // $this->redirectUrl = JRoute::_('?option=' . $this->basicData['option'] . '&view=project&id=' . $state->get('idProject'), false);
                if ( $state -> get('formData') -> projectsstates -> idProjectStepState === 3 ):
                    $this->redirectUrl = JRoute::_($this->commonUrl . '&view=customeredit&id='  . $state -> get('idCustomer'), false);
                else:
                    $this->redirectUrl = JRoute::_($this->commonUrl . '&view=datawholesales&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
                endif;
            
        endif;
    }
}
