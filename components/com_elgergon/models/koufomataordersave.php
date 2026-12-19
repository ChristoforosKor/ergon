<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 
 /**
  * Project save model.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelKoufomataOrderSave extends JModelDatabase
 { 
    function setState(JRegistry $state) {
        parent::setState($state);   
        $table   = JTable::getInstance('koufomataorder');
       
        foreach ( $state -> get('orderData') as $item ):
            $table -> reset();
            $table -> bind( $item );
          
            if ( $table -> id === 0 ) :
                $table -> id = null;
            endif;
            $table -> store();
        endforeach;
        unset($item);
    }
}