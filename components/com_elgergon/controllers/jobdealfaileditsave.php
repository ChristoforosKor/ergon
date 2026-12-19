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
class ElgergonControllerJobDealFailEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
          $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'jobdeal'),
            'idProjectState'=> array('INT', 0, array(), 'jobdeal'),
            'idProject'=> array('INT', 0, array(), 'jobdeal'),
            'isNotSuccess'=> array('INT', 0, array(), 'jobdeal'),
            'comments'=> array('STRING', '', array('trim'), 'jobdeal'),
            'stateDate'=> array('STRING', '', array('trim'), 'jobdeal'),
            'competitor'=>array('STRING', '', array('nogreekaccent','upper', 'singlespaces'), 'jobdeal'),
            'cost'=> array('FLOAT', 0, array(), 'jobdeal'),
            'costvat'=> array('FLOAT', 0, array(), 'jobdeal'),
              
        );
   
        
    }
    
    protected function setRedirect()
    {
        $state= $this->model->getState();
        $errors = $state->get('errors');
        CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        $this->redirectUrl = JRoute::_($this->commonUrl . '&view=project&id=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '#projectSteps' , false);
    }
}
?>
