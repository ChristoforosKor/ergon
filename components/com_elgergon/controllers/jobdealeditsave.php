<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * Controller that saves job deal's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerJobDealEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
          $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'jobdeal'),
            'idProject'=> array('INT', 0, array(), 'jobdeal'),
            'idProjectState'=> array('INT', 0, array(), 'jobdeal'),
            'idProposal'=>array('INT', 0, array(), 'jobdeal'),
            'initCost' => ['FLOAT', 0, [], 'jobdeal'],
            'discount' => ['FLOAT', 0, [], 'jobdeal'],
            'cost'=> array('FLOAT', 0, array(), 'jobdeal'),
            'costvat'=> array('FLOAT', 0, array(), 'jobdeal'),
            'insuranceCost'=> array('FLOAT', 0, array(), 'jobdeal'),
            'isNotSuccess'=> array('BOOLEAN', false, array(), 'jobdeal'),
            'kefkod'=>array('STRING', '', array('trim'), 'jobdeal'),
            'commission'=>array('FLOAT', 0, array('trim'), 'jobdeal'),
            'extraFee'=>array('FLOAT', 0, array('trim'), 'jobdeal'),
            'competitor'=> array('STRING', '', array('trim'), 'jobdeal'),
            'percentSalary'=> array('FLOAT', 0, array('trim'), 'jobdeal'),
            'isExtraFeeSplitable'=> array('BOOLEAN', false, array(), 'jobdeal'),
            
            'stateComments'=> array('STRING', '', array('trim'), 'projects_projectsstates'),
            'stateDate'=> array('STRING', '', array('trim'), 'projects_projectsstates')              
        );       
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
            $this->redirectUrl = JRoute::_('index.php?option=com_elgergon&Itemid=116&lang=el&view=jobdeal&id=' . $state->get('id') . '&idProjectState=' . $state->get('idProjectState') . '&idProject=' . $state->get('idProject') . '&idStep=7' , false);
//            if($state->get('id', 0) > 0)
//            {
//                $this->redirectUrl = JRoute::_('index.php?option=com_elgergon&Itemid=116&lang=el&view=jobdeal&id=' . $state->get('id') . '&idProjectState=' . $state->get('idProjectState') . '&idProject=' . $state->get('idProject') . '&idStep=7' , false);
//            }
//            else 
//            {
//                $this->redirectUrl = JRoute::_($this->commonUrl . '&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
//            }
            
        }
    }
}
