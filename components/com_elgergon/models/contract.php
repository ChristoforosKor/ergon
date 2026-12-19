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
class ElgergonModelContract extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query  ->select('p.id, idProjectState, contractFile, warrantyFile')
                ->from('haedf_elg_ergon_projectstates_contract p')
                ->where('p.id = ' . $state->get('id'));
        $db->setQuery($query);
        $proposal = $db->loadObject();
        $data->data = ($proposal ==null ? DataUtils::getNullProposal():$proposal);
        $data->origin = 'contract';
        $state->set('data', $data);
        
        return $state;
    }
}