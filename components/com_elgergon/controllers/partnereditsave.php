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
class ElgergonControllerPartnerEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'partner'),
            'externalPartner'=> array('STRING', 0, array('nogreekaccent','upper','trim', 'singlespace'), 'partner'),
            'idPartnerType'=> array('INT', 0, array(), 'partner'),
            'telephone'=>array('INT', 0, array(), 'partner'),
            'email'=> array('STRING', 0, array('nogreekaccent','trim', 'singlespace'), 'partner')   
            
        );
     
        
    }
    
    protected function setRedirect()
    {
        
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=partners' , false);
        }
        else {

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=partners', false);
        }
    }
}
?>
