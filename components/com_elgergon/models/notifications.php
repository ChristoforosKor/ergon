<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require 'datautils.php';
 /**
  * Calls model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgergonModelNotifications extends JModelDatabase{ 
    function getState() {
        $idUser = JFactory::getUser()->id;
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("distinct n.id, n.idProjectProjectState, ps.idProject, prt.projectType
                        , concat (c.surname, ' ', c.firstname) as customername, c.telephone, c.mobile, c.email as customeremail
                        , pst.projectStep, stst.stepState, datediff(curdate(), ps.stateDate) as delay, 
                        stateDate, stateComments, ndm.idUser")
                ->from("#__elg_ergon_notification n ")
                ->innerJoin ("#__elg_ergon_projects_projectsstates  ps on n.idProjectProjectState = ps.id")
                ->innerJoin("#__elg_ergon_projects p on p.id = ps.idProject")
                ->innerJoin("#__elg_ergon_projecttypes prt on prt.id = p.idProjectType")
                ->innerJoin("#__elg_ergon_customers c on c.id = p.idCustomer")
                ->innerJoin("#__elg_ergon_stepstates stst on stst.id = ps.idProjectStepState")
                ->innerJoin("#__elg_ergon_projectsteps pst on pst.id = ps.idProjectStep")
                ->innerJoin("#__elg_ergon_notification_delivery_mail ndm on ndm.idNotification = n.id")
                ->where("  ps.idProjectStepState in(1,2)  and ndm.idUser = " . $idUser);
        $db->setQuery($query);
       // echo $query->dump();
        $state = parent::getState();
        $state->set('data', $db->loadObjectList());     
        
        return $state;
    }
}
?>