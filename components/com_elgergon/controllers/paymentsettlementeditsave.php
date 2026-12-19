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
class ElgergonControllerPaymentSettlementEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'notstored'),
            'idStatus'=>array('INT', 0, array(), 'notstored')

        );
   
        
    }
    
    protected function setRedirect()
    {
        $inp = JFactory::getApplication()->input;
        $state= $this->model->getState();
        $idJobDeal = $state->get('idJobDeal');
        $errors = $state->get('errors');
        CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        $this->redirectUrl = JRoute::_('index.php?option=com_elgergon&Itemid=116&view=jobdeal&id=' . $idJobDeal , false);

    }
}
