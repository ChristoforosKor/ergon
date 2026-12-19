<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelKoufomataOrder extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $state->set('data', [ 'koufomata_order' => $this -> getOrderData($this -> getDb(), $state -> get('project_proposal_id') ) ]);
        return $state;
    }
    
    private function getOrderData($db, $project_proposal_id)
    {
        $query = $db -> getQuery(true);
        $query -> select('place,  st.shutter_type, op.opening_type, isDroped, tc.thincover, s.series, ct.cover_type, o.color, o.dimensions, o.cover_dimensions, o.price, o.project_proposal_id, o.quantity')
                -> from ( '#__el_koufoma_order  o')
                -> innerJoin('#__el_koufoma_shutter_type st on o.shutter_type_id = st.id and o.project_proposal_id = ' . $project_proposal_id)
                -> innerJoin ('#__el_koufoma_opening_type op on o.opening_type_id = op.id')
                -> innerJoin ('#__el_koufoma_thincover tc on o.thincover_id = tc.id')
                -> innerJoin ('#__el_koufoma_series s on o.series_id = s.id')
                -> innerJoin ('#__el_koufoma_cover_type ct on o.cover_type_id = ct.id');
        return $db -> setQuery( $query ) -> loadAssocList();
    }
}