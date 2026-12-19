<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontroller.php';

 /**
  * elgergon controller that saves proposals for lamps project.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  *
  */
class ElgergonControllerProposalSave extends ItemController
{
    
    
    public function execute()
    {
        $subData = 
        [
            'idProjectState' => $this -> input -> getInt('idProjectState', 0),
            'idProject' => $this -> input -> getInt('idProject', 0),
            'installments' => $this -> input -> getInt('installments', 0),
            'discount' => $this -> input -> getFloat('discount', 0),
            'idProposalType' => $this -> input -> getInt('idProposalType', 0),
            'idProposalCategory' => $this -> input -> getInt('idProposalCategory', 0)
        ];        
        $state = new JRegistry($this->basicData);
        $state -> set('subData', $subData);
        $this -> model -> setState ($state);
        $this -> input ->set('idProposal', $this -> model -> getState() -> get('idProposal'));
        $this -> redirectUrl = $this -> commonUrl .'&view=proposals&idProjectState=' . $this -> basicData['idProjectState'] . '&idProject=' . $this -> basicData['idProject'];
    }
}

