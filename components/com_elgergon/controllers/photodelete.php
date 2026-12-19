<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves photos.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerPhotoDelete extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'photos'),
        );
        parent::__construct($input, $app);
    }
    
    protected function setRedirect()
    {
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        $this->redirectUrl = JRoute::_($this->commonUrl . '&view=' . $this->basicData['typeview'] . '&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'], false);
    }       

}
?>
