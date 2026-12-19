<?php


/**
 * @copyright (c) 2018, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 
 /**
  * Appointment edit item html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelKoufomataOrderEdit extends JModelDatabase
{ 
       
    function getState() {
        $state = parent::getState();
        $db = $this -> getDb();
        $state -> set( 'data', [
            'koufomataOrder' => $this -> db -> setQuery("select id, place, shutter_type_id, opening_type_id, isDroped, thincover_id, series_id, cover_type_id"
                    . ", quantity, color, dimensions, cover_dimensions, price, project_proposal_id from #__el_koufoma_order "
                    . " where project_proposal_id = " . $db -> quote ( $state -> get('id') ) )
                -> loadAssocList()
        ]);
        return $state;
    }
}