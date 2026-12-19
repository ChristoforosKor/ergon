<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollerview.php';
 
 /**
  * elgergon controller for project sumamries.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerProjectsSummary extends ItemControllerView{
     
    
    public function execute()
    {
        $this -> basicData['dateFrom'] = $this -> input -> getString('dateFrom', '');
        $this -> basicData['dateTo'] = $this -> input -> getString('dateTo', '');
        parent::execute();        
    }      
}
