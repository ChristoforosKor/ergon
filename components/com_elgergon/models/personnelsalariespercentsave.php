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
  require JPATH_COMPONENT_SITE . '/models/modelsavestep2.php';
        
  class ElgergonModelPersonnelSalariesPercentSave extends ModelSaveStep2
  { 
    function setState(JRegistry $state) 
    {
       
        $table = JTable::getInstance('workpayment');
        $data = $state -> get('formData');
        foreach( $data -> workpayment -> amount as $idWP => $amount):
            if ( is_numeric($amount) ):
                $table -> id = $idWP;
                $table -> payment_date = $data -> workpayment -> paymentDate;
                $table -> amount = $amount;
                $table -> store();
            endif;
        endforeach;
        unset($idWP);
        unset($amount);
    }
}