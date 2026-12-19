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

class ElgergonModelDataPower extends JModelDatabase{ 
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
        $data->dataFooter = DataUtils::getDataFooterView($db, $idProjectState, '#__elg_ergon_projectstates_data_power');
        $state->set('data', $data);
        return $state;
    }
    
    private function getData($db, $query, $idProjectState)
    {
        $query->clear();
        $query -> select ("d.id, idProjectState, at.appointmentType, d.appointmentDate, d.appointmentDateTo"
                . ",sendMail, sendFax, sendAddress"
                . ", pp.provider, pv.voltage, cc.contract_category, kwh_cost, power_cost, guarantee, has_rest, has_settlement ")
        -> from("#__elg_ergon_projectstates_data_power d")
        -> leftJoin("#__elg_ergon_appointment_types at  on d.idAppointmentType = at.id")
        -> innerJoin("#__elg_power_provider pp on d.provider_id = pp.id")
        -> innerJoin("#__elg_power_voltage pv on d.voltage_id = pv.id")
        -> innerJoin("#__elg_power_contract_category cc on d.contract_category_id = cc.id")
        -> where ("idProjectState = $idProjectState");
        $db -> setQuery($query);
        return $db -> loadAssocList();
    }
    
    
    
    
}