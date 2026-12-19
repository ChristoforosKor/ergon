<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Proposal edit item html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelProposalSystemAdmin extends JModelDatabase{ 
       
    
    function getState() {
        $state = parent::getState();
        $db = $this -> getDb();
        $query = $db -> getQuery(true);
        $query -> select("id, category_id , glue, thermal_insulation, basic_layer, coating, L, lambda") -> from("#__elg_ergon_proposal_system");        
        $state -> set('data', [ 'systems' => $db->setQuery ( $query ) -> loadAssocList() ] );
        return $state;
    }
  }
