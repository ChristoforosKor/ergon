<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  * @version 1.0
  * 
  */
class ElgergonControllerAfterSalesEditSave extends ItemControllerSave{
     
    
    protected function setRedirect()
    {
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') , false);
        }
        else {
            $db = JFactory::getDbo();
            $query = $db->getQuery(true);
            $db->setQuery($query);
            $query->clear();
            $query->select('idProject')->from('#__elg_ergon_projects_projectsstates')->where('id=' . $state->get('idProjectState'));
            $idProject = $db->loadResult();
            if(!isset($idProject)) $idProject = 0;
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=project&id=' . $idProject . '#projectSteps', false);
        }
    }
}
?>
