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
        
  class ElgergonModelImplementationMaterialEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
       
        $input = JFactory::getApplication()->input;
        $idPacket = $input->getInt('idPacket', 0);
        $idImplementation = $state->get('idImplementation');
        $form['implementationmaterial'] = JForm::getInstance('implementationmaterial', Utils::getDefaultFormPath() .'/implementationmaterial.xml');
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $idProject = $state->get('idProject',0);
       
        if($idImplementation > 0):
            $row = JTable::getInstance('implementationmaterial');
            $row->load(array('idImplementation'=>$idImplementation));
            $form['implementationmaterial']->bind($row);
            $idProjectType = '';
        else:
            $idProjectType = DataUtils::getProjectType($db, $idProject);
        endif;
        if(method_exists($this, "getMaterials$idProjectType")):
            $func = "getMaterials$idProjectType";
        else:
            $func = "getMaterials";
        endif;
        $materials = $this -> $func($db, $query, $idImplementation, $idProject, $idPacket);   
        $state->set('materials', $materials);
        $state->set('forms', $form);
        return $state;
    }
    
    private function getMaterials($db, $query, $idImplementation, $idProject, $idPacket)
    {
        $query->clear();
        $db->setQuery($query);
        $query->select("distinct imm.id, m.id as idMaterial, m.code, m.material, m.idUnit, mu.materialunit, m.unitprice, imm.quantity ")
                ->from("#__elg_ergon_material m")
                ->innerJoin("#__elg_ergon_materialunit mu on m.idUnit = mu.id")
                ->innerJoin("#__elg_ergon_material_projecttype mp on  m.id = mp.idMaterial and mp.idProjectType 
                    in (select idProjectType from #__elg_ergon_projects where id = $idProject)")
                ->leftJoin("#__elg_ergon_projectstates_implementation_material imm on m.id = imm.idMaterial and idImplementation = $idImplementation and idPacket = $idPacket")
                ->leftjoin('#__elg_ergon_projectstate_implementation_packet imp on imm.idPacket = imp.idPacket')
                ->order("m.code");
        return $db -> loadAssocList();
    }
    
    private function getMaterials16($db, $query, $idImplementation, $idProject, $idPacket)
    {
        $query->clear();
        $db->setQuery($query);
        $query->select("0 as id, dt.idNewLamp as idMaterial,  m.code, m.material, m.idUnit, mu.materialunit, m.unitprice, dt.quantity")
        -> from("#__elg_ergon_projectstates_data_lamp d")
        -> innerJoin("#__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp")       
        -> innerJoin("#__elg_ergon_projects_projectsstates ps on d.idProjectState = ps.id and ps.idProject = $idProject")
        -> innerJoIN("#__elg_ergon_material m on dt.idNewLamp = m.id")
        -> innerJoin("#__elg_ergon_materialunit mu on m.idUnit = mu.id")
        -> order ("code");
        return $db -> loadAssocList();
    }
    
    private function getMaterials17($db, $query, $idImplementation, $idProject, $idPacket) {
        return $this ->getMaterials16($db, $query, $idImplementation, $idProject, $idPacket);
    }
}