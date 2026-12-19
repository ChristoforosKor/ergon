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
  require 'modelsavestep.php';
        
  class ElgergonModelPersonnelSalariesEditSave extends ModelSaveStep{ 
       
    function getState() {
        $state = parent::getState();
        
        
//        $db = $this->getDb();
//        $query = $db->getQuery(true);
//        
//        $query->select(' m.id, m.material, mu.materialUnit, unitPrice')
//                ->from("#__elg_ergon_material m")
//                ->innerJoin("#__elg_ergon_materialunit mu on m.idUnit = mu.id  ")
//                ->where("m.id in (" . implode(",", $this->data->implementationmaterial->idMaterial) . ")" );
//        $db->setQuery($query);
//        $data = $db->loadAssocList("id");
//        $query->clear();
       
        
        $cnt = count($this->data->personnelsalaries->idImplementation);
        for($i = $cnt - 1; $i>=0 ; $i--)
        {
            if($this->data->personnelsalaries->dayFraction[$i] != '' && is_numeric($this->data->personnelsalaries->dayFraction[$i]))
            {
                $this->tables['personnelsalaries']->id  = null;
                $this->tables['personnelsalaries']->paymentDate  = $this->data->personnelsalaries->paymentDate;
                $this->tables['personnelsalaries']->idImplementation  = $this->data->personnelsalaries->idImplementation[$i];
                $this->tables['personnelsalaries']->idProjectState =  $this->data->personnelsalaries->idProjectState[$i];
                $this->tables['personnelsalaries']->idProject = $this->data->personnelsalaries->idProject[$i];
                $this->tables['personnelsalaries']->idExternalPartner = $this->data->personnelsalaries->idPersonnel[$i];
                $this->tables['personnelsalaries']->dayFraction = $this->data->personnelsalaries->dayFraction[$i];
                $this->tables['personnelsalaries']->overHour = $this->data->personnelsalaries->overHour[$i];
                $this->tables['personnelsalaries']->insurance = $this->data->personnelsalaries->insurancePayment[$i];
                $this->tables['personnelsalaries']->dayCost = $this->data->personnelsalaries->dayFraction[$i] * $this->data->personnelsalaries->dayPayment[$i]  ;
                $this->tables['personnelsalaries']->overCost = $this->data->personnelsalaries->overHour[$i] * $this->data->personnelsalaries->overduePayment[$i] ;
                $this->tables['personnelsalaries']->amount = $this->tables['personnelsalaries']->dayCost + $this->tables['personnelsalaries']->overCost ;
 
                
                $this->tables['personnelsalaries']->store();
            }
            
        }
         
        
     
        return $state;
    }
}
?>