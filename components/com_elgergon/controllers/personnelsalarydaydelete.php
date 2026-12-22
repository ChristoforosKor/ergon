<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/controllers/itemcontroller.php';
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';

 /**
  * elgergon controller that deletes the daily wages of one employee for one day
  * (rows of #__elg_ergon_personnel_salaries) together with the employee's assignment
  * to the corresponding implementations (#__elg_ergon_projectstates_implementation_personnel).
  * Called from the weekly salary table (layouts/salarytable.php).
  *
  * Values are read explicitly from POST (not through ItemControllerSave) so that no
  * value is ever taken from the session for a delete.
  *
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  *
  */
class ElgergonControllerPersonnelSalaryDayDelete extends ItemController
{
    public function execute()
    {
        $app = JFactory::getApplication();
        $weekStart = $this->input->post->getString('weekstart', '');
        $impYear = $this->input->post->getInt('impyear', 0);
        if ( preg_match('/^\d{4}-\d{2}-\d{2}$/', $weekStart) ):
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=salarytable&controller=salarytable&weekstart=' . $weekStart . '&impyear=' . $impYear, false);
        else:
            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=personnelsalaries', false);
        endif;

        if ( !JSession::checkToken('post') ):
            $app->enqueueMessage(JText::_('JINVALID_TOKEN'), 'error');
            return;
        endif;

        if ( !DataUtils::canDeletePersonnelSalaries() ):
            $app->enqueueMessage(JText::_('JERROR_ALERTNOAUTHOR'), 'error');
            return;
        endif;

        $idPartner = $this->input->post->getInt('idPartner', 0);
        $salaryDate = $this->input->post->getString('salaryDate', '');
        $dateParts = array();
        $isValidDate = preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $salaryDate, $dateParts) === 1
                && checkdate((int) $dateParts[2], (int) $dateParts[3], (int) $dateParts[1]);
        if ( $idPartner <= 0 || !$isValidDate ):
            $app->enqueueMessage(JText::_('COM_ELGERGON_SALARY_DAY_DELETE_NOT_FOUND'), 'warning');
            return;
        endif;

        $this->basicData['idPartner'] = $idPartner;
        $this->basicData['salaryDate'] = $salaryDate;
        parent::execute();

        $state = $this->model->getState();
        $errors = $state->get('errors', array());
        if ( count($errors) > 0 ):
            foreach ( $errors as $error ):
                $app->enqueueMessage($error, 'error');
            endforeach;
        elseif ( $state->get('deletedSalaries', 0) == 0 ):
            $app->enqueueMessage(JText::_('COM_ELGERGON_SALARY_DAY_DELETE_NOT_FOUND'), 'warning');
        else:
            $app->enqueueMessage(JText::sprintf('COM_ELGERGON_SALARY_DAY_DELETED', $state->get('deletedSalaries'), $state->get('deletedAssignments')));
        endif;
    }
}
