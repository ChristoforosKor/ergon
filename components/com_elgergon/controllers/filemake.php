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
class ElgergonControllerFileMake extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            'idFileType'=> array('INT', 0, array(), 'projectsstates_proposals')
        );      
        parent::__construct($input, $app);
        $this ->setSubmitedValues('formData');
    }
    
    public function execute() 
    {
        $idFileType = $this -> basicData['formData']['projectsstates_proposals'] ['idFileType'];
         if ( file_exists(JPATH_COMPONENT_SITE . '/models/filemakeft' . $idFileType . '.php')):
            require_once JPATH_COMPONENT_SITE . '/models/filemakeft' . $idFileType . '.php';
            $modelClass = Utils::COMPONENT_NAME . 'ModelFileMakeFT' . $idFileType;
            $model =  new $modelClass();
            $state = new Jregistry( $this -> basicData );
            $state -> set('idFileType', $idFileType);
            $model -> setState($state);
            parent::execute();
        else:            
            $this -> app -> enqueueMeassage('Ο τύπος αρχείου δεν υποστηρίζεται', 'warning'); 
        endif;
        $this->setRedirect();
    }
    
    protected function setRedirect()
    {
        
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . $this->basicData['view'] . '&idProjectState=' . $state -> get('idProjectSate') . '&idFileType=' . $state -> get('idFileType', 0)  , false);
        }
        else {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=filelist&id=' . '&idProjectState=' . $state -> get('idProjectState'), false);
        }
    }
}
