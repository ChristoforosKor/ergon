<?php
/*------------------------------------------------------------------------
# com_elgergasia - e-logism job agency application
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/

defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/models/datautils.php';
class ElgergonModelPartner extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $id = $state->get('id', 0);
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("ep.id, externalPartner, idPartnerType, telephone, email, pt.partnerType")
                ->from("#__elg_ergon_externalpartners ep")
                ->innerJoin("#__elg_ergon_partnertypes pt on ep.idPartnerType = pt.id")
                ->order("partnerType, externalPartner")
                ->where("ep.id = " . $id);
        $db->setQuery($query);
        $data->partner = $db->loadObject();
        $state->set('data', $data);
        return $state;
    }
}
?>