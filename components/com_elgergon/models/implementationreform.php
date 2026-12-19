<?php
/*------------------------------------------------------------------------
# com_elgergasia - e-logism's project managment
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
        
  class ElgergonModelImplementationReform extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data= new stdClass();
        $db = $this->getDb();
        $idProjectState = $state->get('idProjectState');
        $query = $db->getQuery(true);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject', 0));
        $query->clear();
        $query->select("id, idProject, idProjectState, idProjectStepState, idProjectStep, idNextStep, stateDate, stateRecordedDate, stateComments")
                ->from("#__elg_ergon_projects_projectsstates where id = " . $idProjectState);
        $db->setQuery($query);
        $projectState = $db->loadObject();
        $data->projecState = ($projectState == null? DataUtils::getNullProjectState(): $projectState);
        $query->clear();
        $query->select("id, idProject, idProjectState, implementationDate")
                ->from("#__elg_ergon_projectstates_implementation")
                ->where("idProjectState = " . $idProjectState);
        $db->setQuery($query);
        $dataImplementation = $db->loadObject();
        $data->implementation = ($dataImplementation == null? DataUtils::getNullImplementation():$dataImplementation);
        if($data->implementation->id >0)
        {
            $query->clear();
            $query->select("p.id, ip.id as itemID, fullname, ps.personnelspeciality, pr.projectRole")
                    ->from("#__elg_ergon_projectstates_implementation_personnel ip")
                    ->leftJoin("#__elg_ergon_personnel p on ip.idPersonnel = p.id")
                    ->leftJoin("#__elg_ergon_personnelspecialities ps on p.idSpeciality = ps.id")
                    ->leftJoin('#__elg_ergon_projectroles pr on ip.idProjectRole = pr.id')
                    ->where("ip.idImplementation = " . $data->implementation->id . ($state->get('id',0) > 0 ? ' and ip.id = ' . $state->get('id',0) : ''));
           // echo $query->dump();
            $db->setQuery($query);
            $data->personnel = $db->loadObjectList();
            $query->clear();
            $query->select("m.id, im.id as itemID, m.material, mu.materialunit, im.quantity, im.unitPrice, im.cost")
                    ->from("#__elg_ergon_projectstates_implementation_material im")
                    ->leftJoin("#__elg_ergon_material m on im.idMaterial = m .id")
                    ->leftJoin("#__elg_ergon_materialunit mu on m.idUnit = mu.id")
                    ->where("im.idImplementation =" . $data->implementation->id . ($state->get('id',0) > 0 ? ' and im.id = ' . $state->get('id',0) : ''));
            $db->setQuery($query);
            $data->material = $db->loadObjectList();
        }
        else
        {
            $data->personnel = array();
            $data->material = array();
        }
        $state->set('data', $data);
        return $state;
    }
}
?>