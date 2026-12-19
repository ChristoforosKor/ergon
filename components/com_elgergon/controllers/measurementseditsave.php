<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_SITE .'/components/com_elgergon/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves thermal doma's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerMeasurementsEditSave extends ItemControllerSave{
    protected $task; 
    public function __construct($input = null, $app = null) {
            
            parent::__construct($input, $app);
            switch($this->input->get('idProjectType',0))
            {
                case 1 : $this->task = 'thermaldoma';
                    break;
                case 7 : $this->task = 'floorelevation';
                    break;
                case 9 :
                case 6 : $this->task = 'dryasphaltic';
                    break;
            }
            
            $ids = array(
           
           
            'idProjectState'=> array('INT', 0, array(), 'measurements')
        );
        $this->submitedValues = array_merge($ids, self::getConstraints($this->task)) ;
        require_once JPATH_SITE . '/components/com_elgergon/models/measurements' . $this->task . 'editsave.php';
        $modelClass = 'elgergonmodelmeasurements' . $this->task . 'editsave';
        $this->model = new $modelClass;
        
    }
    
    protected function setRedirect()
    {
        
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectSate'] , false);
        }
        else {

            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=project&id=' . $this->basicData['idProject'], false);
        }
    }
    
    /**
     * 
     * @param String the group of measurements we want eg thermaldoma.
     * @return Array Returns an array with the constraints on the input
     */
    
    public static function getConstraints($task)
    {
        $taskname = 'measurements' . $task . 'editsave';
        require_once JPATH_COMPONENT_SITE . '/controllers/' . $taskname . '.php';
        return $taskname::getConstraints();
    }
}
?>
