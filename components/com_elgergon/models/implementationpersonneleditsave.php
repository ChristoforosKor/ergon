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
 require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
        
  class ElgergonModelImplementationPersonnelEditSave extends ModelSave{ 
       
    function setState(JRegistry $state) {
        parent::setState($state); 
        $idImplementation = $this->data->implementationpersonnel->idImplementation;
        $data = $this->data->implementationpersonnel;
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $query->delete('#__elg_ergon_projectstates_implementation_personnel')->where('idImplementation = ' . $this->data->implementationpersonnel->idImplementation);
        $db->setQuery($query);
        $db->execute();
        $query->clear();
        $cnt = count($data->idPersonnel);

        for($i = $cnt -1; $i >= 0; $i-- ) {
           if($data->payday[$i] > 0) {
                $this->tables['implementationpersonnel']->id = null ;
                $this->tables['implementationpersonnel']->idImplementation = $data->idImplementation;
                $this->tables['implementationpersonnel']->payday = $data->payday[$i];
                $this->tables['implementationpersonnel']->overdue = $data->overdue[$i];
                $this->tables['implementationpersonnel']->idPersonnel = $data->idPersonnel[$i];
                $this->tables['implementationpersonnel']->store();
           }
           else {
               if($data->idItem[$i] > 0 ) {
                    $this->tables['implementationpersonnel']->delete($data->idItem[$i]);
               }
           }
        }

     
        return $state;
    }
}
?>