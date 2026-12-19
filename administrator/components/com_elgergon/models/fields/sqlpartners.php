<?php

/*------------------------------------------------------------------------
# com_elgalocrm - e-logism aluminum salesmen joomla component
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/


JFormHelper::loadFieldClass('sql');

class JFormFieldSQLPartners extends JFormFieldSQL {
   
    public $type = 'SQLPartners';
        
        

    protected function getOptions() {
        $idPartner = $this->element['partner_id'];
        $query = str_replace('{partnerid}', ' where mn.id = ' . $idPartner, $this->element['query']);
        unset($this->element->option);
        $this->element['query'] =  $query ;
       // echo $query;
        return  parent::getOptions();        
    }
}

?>
