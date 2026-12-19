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
        
  class ElgergonModelPersonnelSalaryEditSave extends ModelSaveStep{ 
       
    function getState() {
        $state = parent::getState();
        
        
        
        if($this->data->personnelsalaries->dayCost != '')
        {
            
            $this->tables['personnelsalaries']->id  = $this->data->personnelsalaries->id;
            $this->tables['personnelsalaries']->paymentDate  = $this->data->personnelsalaries->paymentDate;
            $this->tables['personnelsalaries']->idImplementation  = $this->data->personnelsalaries->idImplementation;
            $this->tables['personnelsalaries']->idProjectState =  $this->data->personnelsalaries->idProjectState;
            $this->tables['personnelsalaries']->idProject = $this->data->personnelsalaries->idProject;
            $this->tables['personnelsalaries']->idExternalPartner = $this->data->personnelsalaries->idPersonnel;
            $this->tables['personnelsalaries']->dayCost = $this->data->personnelsalaries->dayCost;
            $this->tables['personnelsalaries']->overPay = $this->data->personnelsalaries->overPay;
            $this->tables['personnelsalaries']->amount = $this->data->personnelsalaries->overPay +  $this->data->personnelsalaries->dayCost;
            $this->tables['personnelsalaries']->store();
        }    
        return $state;
    }
}
?>