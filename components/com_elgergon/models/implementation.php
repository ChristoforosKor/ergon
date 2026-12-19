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
 require dirname(__FILE__) . '/datautils.php';
        
  class ElgergonModelImplementation extends JModelDatabase{ 
       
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
        $data->projectState = ($projectState == null? DataUtils::getNullProjectState(): $projectState);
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

            $data->personnel = DataUtils::getImplementationPersonnel($db,$data->implementation->id, false);
            
            $query->select("m.id, im.id as itemID, m.code, m.material, mu.materialunit, sum(im.quantity) as quantity, im.unitPrice, sum(im.cost) as cost
                    , imp.vechile, imp.departure, it.invoiceType, mt.moveType, imp.kefkod,imp.idPacket")
                    ->from("#__elg_ergon_projectstates_implementation_material im")
                    ->leftJoin("#__elg_ergon_material m on im.idMaterial = m .id")
                    ->leftJoin("#__elg_ergon_materialunit mu on m.idUnit = mu.id")
                    ->leftJoin('#__elg_ergon_projectstate_implementation_packet imp on im.idImplementation = imp.idImplementation and im.idPacket = imp.idPacket')
                    ->leftJoin('#__elg_invoicetype it on imp.idInvoiceType = it.id')
                    ->leftjoin('#__elg_ergon_movetype mt on imp.idMovetype = mt.id')
                    ->where("im.idImplementation =" . $data->implementation->id . ($state->get('id',0) > 0 ? ' and im.idPacket = ' . $state->get('id',0) : ''))
                    ->group("m.id, im.id, m.code, m.material, mu.materialunit, imp.vechile, imp.departure,  it.invoiceType, im.unitPrice, mt.moveType, imp.kefkod, imp.idPacket")
                    ->order("idPacket, m.material");
           
            $db->setQuery($query);
           // echo $query->dump();
            $data->material = $db->loadObjectList();
        }
        else
        {
          //  $data->personnel = array();
            $data->material = array();
			$data->personnel = array();
        }
        $state->set('data', $data);
        return $state;
    }
}
?>