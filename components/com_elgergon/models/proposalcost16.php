<?php
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Proposal cost for Project type 16.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
    class ElgergonModelProposalCost16 extends JModelDatabase
    { 
             
        function getState() 
        {
            $state = parent::getState();
            $state -> set('data', ['discounts' => $this -> getCost($this ->getDb(), $state -> get('idProject', 0) )] );
            return $state;
        }
       
    
        private function getCost($db, $idProject)
        {

            return  $db -> setQuery("select m.code, m.material, m.unitPrice, sum(quantity )  as quantity
                        from #__elg_ergon_projects_projectsstates ps  
                        inner join #__elg_ergon_projectstates_data_lamp d on d.idProjectState = ps.id and ps.idProject = $idProject
                        inner join #__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp 
                        inner join #__elg_ergon_material m on dt.idNewLamp = m.id 
                        group by m.code, m.material, d.wattCost, dt.newWatt, m.unitPrice") -> loadAssocList();
        }
}