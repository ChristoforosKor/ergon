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
class ElgergonControllerExternalPartnersAdminEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            $this->submitedValues = array(
                'id'=> array('INT', 0, array(), 'externalpartner'),
                'externalPartner'=>array('STRING', 0, array('upper','nogreekaccent'), 'externalpartner'),
                'telephone'=> array('STRING', 0, array(), 'externalpartner'),
                'email'=> array('STRING', 0, array(), 'externalpartner'),
                'payday'=> array('FLOAT', 0, array(), 'externalpartner'),
                'overdue'=> array('FLOAT', 0, array(), 'externalpartner'),
                'insurance'=> array('FLOAT', 0, array(), 'externalpartner'),
                'idPartnerType'=>array('INT', 0, array(), 'externalpartner')
                
        );
   
        
    }
    
//    protected function setRedirect()
//    {
//        $inp = JFactory::getApplication()->input;
//         
//        $idProposal = $inp->getInt('idProposal');
//        $state= $this->model->getState();
//        $idJobDeal = $state->get('idJobDeal');
//        $errors = $state->get('errors');
//        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
//        if($hasErrors) {
//            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectSate'] . '&typeview=' . str_replace('save', '', $this->basicData['controller']) , false);
//        }
//        else {
//
//            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=jobdeal&id=' . $idJobDeal . '&idProposal=' . $idProposal . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
//        }
//    }
}

