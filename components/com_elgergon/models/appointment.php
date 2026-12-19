<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Appointment item html view.
  * @package e-logism.ergon.site.
  * @subpackage models.
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelAppointment extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $id = $state->get('idProjectState', 0);
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $query->select('st.id, st.stateDate, st.stateRecordedDate, st.stateComments, st.idProjectStepState, sts.stepState, '
                . 'st.idProject, ps.projectStep, idProjectStep, u.name')
                -> from ('#__elg_ergon_projects_projectsstates st ')
                -> innerJoin ('#__elg_ergon_stepstates sts on sts.id = st.idProjectStepState ')
                -> innerJoin ('#__elg_ergon_projectsteps ps on st.idProjectStep = ps.id')
                -> innerJoin ('#__elg_ergon_projects p on p.id = st.idProject')
                -> leftJoin ('#__users u on p.idSalesMan = u.id')
                -> where('st.id = ' . $id);
       
        $db->setQuery($query);
        $set1 = $db->loadObject();
        $data->set1 = ($set1 == null  ? DataUtils::getNullProjectState() : $set1);
        $query->clear();
        $data->set2 = DataUtils::getCallsQuery($db, $id);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $data->set1->idProject);
        
        $state->set('data', $data);
        return $state;
    }
}