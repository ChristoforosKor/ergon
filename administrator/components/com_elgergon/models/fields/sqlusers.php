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

class JFormFieldSQLUsers extends JFormFieldSQL {
   
    public $type = 'SQLUsers';
        
        

    protected function getOptions() {
        $idUser = $this->element['user_id'];
        $query = $this->element['query'];
        $userType = Helper::getUSerType($idUser);
        if($userType == Helper::SALES_MAN ) {
            $query = str_replace('{userid}', ' and u.id = ' . $idUser, $query);
            unset($this->element->option);
         }
          else {
            $query = str_replace('{userid}', '', $query);
         }
         $this->element['query'] =  $query ;
         return  parent::getOptions();        
    }
}

?>
