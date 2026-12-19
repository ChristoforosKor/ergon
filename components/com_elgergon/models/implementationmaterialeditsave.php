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
 require JPATH_COMPONENT_SITE . '/models/modelsavestep.php';
        
  class ElgergonModelImplementationMaterialEditSave extends ModelSaveStep{ 
       
    
    function setState(JRegistry $state) {
        $state = parent::setState($state);
        $db = $this->getDb();
        $params = new stdClass();
        $params->materials = $this->data->implementationmaterial->idMaterial;
        $params->quantities = $this->data->implementationmaterial->quantity;
        $params->ids = $this->data->implementationmaterial->id;
        $params->idPackets = $this->data->implementationmaterial->idPacket;
        DataUtils::storeImplementationMaterials($this->tables['implementationmaterial'], $db, $params,$this->state->get('idImplementation', 0));
        return $state;
    }
}