<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
   
 /**
  * Reponse from consumer for lamps exported data.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
class ElgergonModelExportLampsResponse extends JModelDatabase
{ 
    function setState(JRegistry $state) {
        $status = [];
        $resps = $state -> get('data')['resp'];
       
        // if ( count($resps[0]) > 0 ):
			// $cIds = implode(',', $resps[0]);
            // foreach($resps[0] as $item):
                // $this -> getDb() -> setQuery("update haedf_elg_ergon_projects set exported = 1 where id in ($cIds)") -> execute();
            // endforeach;
            // unset($item);
            // $status[] = 'ok';
        // endif;
        if ( count($resps[1]) > 0 ):
            $hIds = implode(',', $resps[1]);
            $this ->getDb() -> setQuery("update haedf_elg_ergon_projectstates_data_lamp_detail set exported = 1 where id in ($hIds)") -> execute();
          
            $status[] = 'ok';
        endif;
        $state -> set('status', $status);
        parent::setState($state);
    }
}