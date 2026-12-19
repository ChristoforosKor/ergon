<?php
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Proposal cost for Project type 16.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
    class ElgergonModelProposalDiscountEdit16 extends JModelDatabase
    { 
             
        function getState() 
        {
            $state = parent::getState();
            $state -> set('data', ['discounts' => $this -> getCost($this ->getDb(), $state -> get('idProject', 0) )] );
            return $state;
        }
       
    
        private function getCost($db, $idProject)
        {
            $res = [];
            $res[] =  $db -> setQuery("select m.id, m.code, m.material, m.unitPrice, ifNull(m.unitPriceBuy, 0) as unitPriceBuy, sum(quantity )  as quantity, dt.oldWatt, dt.newWatt  
                        from #__elg_ergon_projects_projectsstates ps  
                        inner join #__elg_ergon_projectstates_data_lamp d on d.idProjectState = ps.id and ps.idProject = $idProject
                        inner join #__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp 
                        inner join #__elg_ergon_material m on dt.idNewLamp = m.id 
                        group by m.id, m.code, m.material, d.wattCost, dt.newWatt, m.unitPrice, m.unitPriceBuy, quantity") -> loadAssocList();
        
            $res[]  =   $db -> setQuery("select dt.areaSection, oldLamp, m.code, hourPerDay, dayPerYear, oldWatt, newWatt, lampBase, quantity, d.wattCost, (hourPerDay * dayPerYear * quantity) as hoursQuantity  
            from #__elg_ergon_projects_projectsstates p 
            inner join #__elg_ergon_projectstates_data_lamp d on p.id = d.idProjectState and p.idProject = $idProject
            inner join #__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp
            inner join #__elg_ergon_material m on dt.idNewLamp = m.id order by dt.areaSection") -> loadAssocList();
            return $res;
            
        }
}