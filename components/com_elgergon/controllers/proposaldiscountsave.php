<?php

defined( '_JEXEC' ) or die( 'Restricted access' );

require_once JPATH_COMPONENT_SITE . '/controllers/proposalsave.php';

 /**
  * elgergon controller that saves proposals for lamps project.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  *
  */
class ElgergonControllerProposalDiscountSave extends ItemController
{
    
    
    public function execute()
    {
        $state = new JRegistry($this->basicData);
        $inp2 = $this -> saveProposal();
        $subData = [
            'idProposal' => $inp2 -> getInt('idProposal'),
            'idProject' => $inp2 -> getInt('idProject'),
            'idProposalCategory' => $inp2 -> getInt('idProposalCategory'),
            'discount' => $this -> input -> getFloat('discount', 0),
            'installments' => $this -> input -> get('installments', [], 'INT'),
            'idMaterial' => $this -> input -> get ('idMaterial', [], 'ARRAY' ),
            'itemDiscount' => $this -> input -> get('itemDiscount', [], 'ARRAY'),
            'discountPrice' => $this -> input -> get('discountPrice', [], 'ARRAY')            
        ];
        
        $state -> set('subData', $subData);
        $this -> model -> setState ($state);
        
        $this -> redirectUrl = $this -> commonUrl .'&view=proposals&idProjectState=' . $this -> basicData['idProjectState'] . '&idProject=' . $this -> basicData['idProject'];

    }
    
    private function saveProposal()
    {
        $this -> basicData['model'] = 'proposalsave';
        $this -> basicData['view'] = 'proposalsave';
        $this -> input -> set('basicData', $this -> basicData);
        $c = new ElgergonControllerProposalSave();
        $c -> execute();
        return $c -> getInput();
    }
    
    
}

