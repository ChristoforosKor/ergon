<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPersonnelSalary extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("ps.paymentDate, ep.externalPartner, ps.idProject, pt.projectType, dayCost, overPay, amount")
                ->from("#__elg_ergon_personnel_salaries ps ")
                ->innerJoin("#__elg_ergon_projects p on p.id = ps.idProject")
                ->innerJoin("#__elg_ergon_projecttypes pt on p.idProjectType = pt.id")
                ->innerJoin("#__elg_ergon_externalpartners ep on ps.idExternalPartner = ep.id")
                ->where("ps.id = " . $state->get('id', 0));

        $db->setQuery($query);
        $dataO = $db->loadObject();
        $data->personnelSalary = ($dataO == null ? DataUtils::getNullPersonnelSalary(): $dataO);
        $state->set('data', $data);
        return $state;
    }
}
?>