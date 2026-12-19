<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Projects awaitng model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


defined( '_JEXEC' ) or die( 'Restricted access' );
class ElgergonModelProjectsAwaiting extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("distinct pst.id, idProject, pst.idProjectState, pst.idProjectStepState, idProjectStep, idNextStep, statedate, 
pt.projectType, prst.projectStep,  case when ifNull(nextStep,'') = '' then psta.projectState else concat( ' ',nextStep) end as projectState , stateDate")
                ->from('#__elg_ergon_projects_projectsstates pst ')
                ->innerJoin('#__elg_ergon_projects pr on pst.idProject = pr.id')
                ->innerJoin('#__elg_ergon_projecttypes pt on pr.idProjectType = pt.id')
                ->innerJoin('#__elg_ergon_projectsteps prst on pst.idProjectStep = prst.id')
                ->innerJoin('#__elg_ergon_projectstates psta on pst.idProjectState = psta.id')
                ->leftJoin('#__elg_ergon_projectnextsteps pnst on pnst.id = pst.idNextStep and pnst.id = 4')
                ->where('idProjectStepState = 1 /**or (idProjectState = 4 and idProjectStepState != 4)**/') 
                ->order('projectState,stateDate desc, projectType, projectStep');
        //echo $query->dump();
        $db->setQuery($query);
        $data->set1 = $db->loadObjectList();
        $state->set('data', $data);
        return $state;
    }
}
?>