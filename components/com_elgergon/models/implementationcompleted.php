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
 require JPATH_COMPONENT_SITE . '/models/datautils.php';

  class ElgergonModelImplementationCompleted extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data= new stdClass();
        $db = $this->getDb();
        $idProjectState = $state->get('idProjectState');
        $query = $db->getQuery(true);
        
        
        
        
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject', 0));
        $query->clear();

        $query->select("im.id, ifNull(im.idProject, 0) idProject, im.idProjectState, im.implementationDate, pst.projectStep")
            ->from("#__elg_ergon_projectstates_implementation im ")
            ->innerJoin("#__elg_ergon_projects_projectsstates ps on ps.id = im.idProjectState and im.idProjectState = " . $idProjectState)
            ->innerJoin("#__elg_ergon_projectsteps pst on ps.idProjectStep = pst.id");
                
        $db->setQuery($query);
        $dataImplementation = $db->loadObject();
        $data->implementation = ($dataImplementation == null? DataUtils::getNullImplementation():$dataImplementation);
        $idImplementation = $data->implementation->id;
        $idProject = $data->implementation->idProject;
        if($idImplementation > 0)
        {
            $implementationDate = DateTime::createFromFormat('Y-m-d H:i:s', $data->implementation->implementationDate)->format('Y-m-d');
        
            $query->clear();
            $query->select("p.id as idPersonnel, ip.id as itemID, externalPartner")
                    ->from("#__elg_ergon_projectstates_implementation_personnel ip")
                    ->leftJoin("#__elg_ergon_externalpartners p on ip.idPersonnel = p.id")
                    ->leftJoin('#__elg_ergon_projectroles pr on ip.idProjectRole = pr.id')
                    ->where("p.idPartnerType = 6 and p.id > 0 and ip.idImplementation = " . $data->implementation->id . ($state->get('id',0) > 0 ? ' and ip.id = ' . $state->get('id',0) : ''));
         
            $db->setQuery($query);
            $data->personnel = $db->loadObjectList();

            
            $query->clear();

            $query->setQuery('select p.id as idPersonnel , ifNull(ip.id,0) as idItem,   externalPartner
                , ip.payday, ip.overdue, ip.idImplementation, 0 as ro, ' . $idProject . ' as idProject 
                FROM haedf_elg_ergon_externalpartners p
                LEFT JOIN haedf_elg_ergon_projectstates_implementation_personnel ip 
                on p.id = ip.idPersonnel and ip.idImplementation = ' . $idImplementation . '
                WHERE idPartnerType = 6 and p.id > 0  
                union all
                select p.id as idPersonnel , ifNull(ip.id,0) as idItem,   externalPartner
                , ip.payday, ip.overdue, ip.idImplementation, 1 as ro, im.idProject
                FROM haedf_elg_ergon_externalpartners p
                inner JOIN haedf_elg_ergon_projectstates_implementation_personnel ip 
                on p.id = ip.idPersonnel and ip.idImplementation != ' . $idImplementation . ' 
                inner JOIN haedf_elg_ergon_projectstates_implementation im on im.id = ip.idImplementation and date(im.implementationDate) = date(\'' . $implementationDate . '\') 
                WHERE idPartnerType = 6 and p.id > 0  
                ORDER BY ro, externalPartner');
            $db->setQuery($query);
           
            $data->personnelAvailable = $db->loadAssocList();
            $query->clear();
            $query->select("m.code, m.id, m.material, mu.materialunit, im.unitPrice, sum(im.cost) as cost, sum(im.quantity) as quantity")
                    ->from("#__elg_ergon_projectstates_implementation_material im")
                    ->leftJoin("#__elg_ergon_material m on im.idMaterial = m .id")
                    ->leftJoin("#__elg_ergon_materialunit mu on m.idUnit = mu.id")
                    ->where("im.idImplementation in (select id from #__elg_ergon_projectstates_implementation imp where imp.idProject = $idProject)"    //. $data->implementation->id . 
                            . ($state->get('id',0) > 0 ? ' and im.id = ' . $state->get('id',0) : ''))
                    ->group("m.id, m.material, mu.materialunit, im.unitPrice");
            $db->setQuery($query);
         //   echo $query->dump();
            $data->material = $db->loadObjectList();
        }
        else
        {
            $data->personnel = array();
            $data->material = array();
        }
        
        $data->isOnFinalStep = DataUtils::isImplementationOnLastStep($db, $state->get('idProject'));
       
        $state->set('data', $data);
        return $state;
    }
}
?>