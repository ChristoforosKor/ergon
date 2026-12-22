<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Model that deletes the daily wages of one employee for one day and the employee's
  * assignment to the implementations those wages belong to.
  *
  * Expected state: idPartner (INT, #__elg_ergon_externalpartners.id), salaryDate (Y-m-d, validated by the controller).
  * Resulting state: deletedSalaries, deletedAssignments, errors.
  *
  * The rows deleted are exactly the ones the weekly salary table (models/salarytable.php) shows
  * in the employee's cell for that day: salaries joined to implementations on date(implementationDate).
  *
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  *
  */
class ElgergonModelPersonnelSalaryDayDelete extends JModelDatabase
{
    function setState(JRegistry $state)
    {
        parent::setState($state);
        $state->set('deletedSalaries', 0);
        $state->set('deletedAssignments', 0);
        $state->set('errors', array());

        $idPartner = (int) $state->get('idPartner', 0);
        $salaryDate = (string) $state->get('salaryDate', '');
        if ( $idPartner <= 0 || $salaryDate === '' ):
            return;
        endif;

        $db = $this->getDb();
        $query = $db->getQuery(true);
        $query->select('ps.id, ps.idImplementation')
            ->from('#__elg_ergon_personnel_salaries ps')
            ->innerJoin('#__elg_ergon_projectstates_implementation im on im.id = ps.idImplementation')
            ->where('ps.idExternalPartner = ' . $idPartner)
            ->where('date(im.implementationDate) = ' . $db->quote($salaryDate));
        $db->setQuery($query);
        $rows = $db->loadObjectList();
        if ( count($rows) == 0 ):
            return;
        endif;

        $idsSalary = array();
        $idsImplementation = array();
        foreach ( $rows as $row ):
            $idsSalary[] = (int) $row->id;
            $idsImplementation[(int) $row->idImplementation] = (int) $row->idImplementation;
        endforeach;
        unset($row);

        try
        {
            $db->transactionStart();

            $query = $db->getQuery(true);
            $query->delete('#__elg_ergon_personnel_salaries')
                ->where('id in (' . implode(',', $idsSalary) . ')');
            $db->setQuery($query);
            $db->execute();
            $deletedSalaries = $db->getAffectedRows();

            $query = $db->getQuery(true);
            $query->delete('#__elg_ergon_projectstates_implementation_personnel')
                ->where('idPersonnel = ' . $idPartner)
                ->where('idImplementation in (' . implode(',', $idsImplementation) . ')');
            $db->setQuery($query);
            $db->execute();
            $deletedAssignments = $db->getAffectedRows();

            $db->transactionCommit();

            $state->set('deletedSalaries', $deletedSalaries);
            $state->set('deletedAssignments', $deletedAssignments);
            JLog::add('Deleted personnel salaries [' . implode(',', $idsSalary) . '] and ' . $deletedAssignments
                    . ' implementation assignments of partner ' . $idPartner . ' for ' . $salaryDate
                    . ' by user ' . JFactory::getUser()->id, JLog::INFO, 'com_elgergon');
        }
        catch ( Exception $e )
        {
            $db->transactionRollback();
            $state->set('errors', array($e->getMessage()));
        }
    }
}
