<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 
 /**
  * elgergon controller that saves project's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  */

class ElgergonControllerProposalDataEditSave extends JControllerBase
{
     public function execute() 
     {
        $state = new jRegistry( $this -> input);
        require_once JPATH_SITE . '/components/com_elgergon/models/proposaldataeditsave.php';
        //$modelClass ='ElgergonModelProposalDataEditSave';
        $model = new ElgergonModelProposalDataEditSave();  
        $state -> set ('final_selection', $this -> input -> getInt('final_selection') );
        $state -> set ('selection', $this -> input -> get('selection', [], 'ARRAY') );
        $state -> set ('project_proposal_id', $this -> input -> getInt('project_proposal_Id',  $this -> input -> getInt('project_proposal_id', 0) ) );
        $state -> set('idProjectState', $this -> input -> get('idProjectState' ) );
        $state -> set('idProject', $this -> input -> getInt('idProject', 0 ) );
        $state -> set('city_id', $this -> input -> getInt('city_id', 0 ) );
        $state -> set('final_price', $this -> input -> get('final_price', [], 'ARRAY' ) );
        $state -> set('isolation_thick', $this -> input -> getFloat('isolation_thick', 0 ) );
        $state -> set('felizol_thick', $this -> input -> getFloat('felizol_thick', 0 ) );
        $state -> set('bu', $this -> input -> getFloat('bu', 0) );
        $state -> set('by', $this -> input -> getFloat('by', 0) );
        $state -> set('double_quantity', $this -> input -> get('double_quantity', [], 'ARRAY') );
        $state -> set('triple_quantity', $this -> input -> get('triple_quantity', [], 'ARRAY') );
        $state -> set('discount_prc', $this -> input ->getFloat('discount_prc') );
        $state -> set('material_cost', $this -> input ->getFloat('material_cost') );
        $state -> set('material_cost2', $this -> input ->getFloat('material_cost2') );
        $state -> set('total_cost', $this -> input ->getFloat('total_cost') );
        $state -> set('labor_cost', $this -> input ->getFloat('labor_cost') );
        
        require_once JPATH_SITE . '/components/com_elgergon/controllers/koufomataordersave.php';
        $this -> input -> set('ctype', ['get','koufomata']);
        $crlKouf = new ElgergonControllerKoufomataOrderSave( $this -> input );
        $crlKouf -> execute();
        $model -> setState($state);        
         JFactory::getApplication() ->redirect('index.php?option=com_elgergon&Itemid=113&lang=el&view=proposals&idProjectState=' . $state -> get('idProjectState') . '&idProject=' . $state -> get('idProject') . '&idStep=47');
        
    }
    public function redirect(){}
}