<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Gutter data model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/models/datautils.php';

class ElgergonModelDataLamp extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $idProjectState = $state->get('idProjectState');
        $idProject = $state->get('idProject');
        $db = $this->getDb();
        $query = $db->getQuery();
        $data->set1 = $this ->getData($db, $query, $idProjectState); 
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $data->photos = DataUtils::getProjectStatePhotos($db, $query, $idProjectState);
        $data->dataFooter = DataUtils::getDataFooterView($db, $idProjectState, '#__elg_ergon_projectstates_data_lamp');
        $data -> costs = $this -> getCosts($db, $query, $idProject);
        $state->set('data', $data);
        return $state;
    }
    
    private function getData($db, $query, $idProjectState)
    {
        $query->clear();
        $query -> select ("d.id, idProjectState, at.appointmentType, d.appointmentDate, d.appointmentDateTo,"
                . "sendMail, sendFax, sendAddress, dt.areaSection, dt.idAreaSection, dt.oldLamp, m.code, dt.hourperday, "
                . "dt.dayperyear, dt.oldWatt, dt.newWatt, dt.lampBase, dt.quantity, ifNull(pc.powerCompany, '') as powerCompany, ifNull(pt.powerType, '') as powerType, d.wattCost, mt.merchantType ")
        -> from("#__elg_ergon_projectstates_data_lamp d")
        -> leftJoin("#__elg_ergon_appointment_types at  on d.idAppointmentType = at.id")
        -> leftJoin("#__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp")
        -> leftJoin("#__elg_ergon_material m on dt.idNewLamp = m.id")
        -> leftJoin("#__elg_ergon_power_company pc on d.idPowerCompany = pc.id")
        -> leftJoin("#__elg_ergon_power_type pt on d.idPowerType = pt.id")
        -> leftJoin("#__elg_ergon_power_merchant_type mt on d.idMerchantType = mt.id")
        -> where ("idProjectState = $idProjectState")
        -> order('dt.idAreaSection');
        $db -> setQuery($query);
        return $db -> loadAssocList();
    }
    
    private function getCosts($db, $query, $idProject)
    {
        $query -> clear();
        $query -> select(' (dt.hourperday * dt.dayperyear * dt.oldWatt * d.wattCost) as oldWattCost,   
            sum(dt.hourperday * dt.dayperyear * dt.newWatt * d.wattCost) as newWattCost, 
            sum(m.unitprice * dt.quantity) as cost')
        -> from ('#__elg_ergon_projectstates_data_lamp d')
        -> innerJoin('#__elg_ergon_projects_projectsstates ps on d.idProjectState = ps.id')
        -> innerJoin('#__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp')
        -> innerJoin('#__elg_ergon_material m on dt.idNewLamp = m.id')
        -> where("ps.idProject = $idProject");
       // -> group('by d.id, dt.areaSection, d.wattCost');
        $db -> setQuery($query);
        return $db -> loadObjectList();
    }
    
    
}