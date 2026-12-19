<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave2.php';
 require 'datautils.php';
 /**
  * Data dry asphaltic save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelMaterialsAdminEditSave extends ModelSave2
 { 
    function setState(JRegistry $state) {
       parent::setState($state); 
       $res = $this->tables['material']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['material']->getErrors());
       }
        $t2 = JTable::getInstance('materialprojecttype');
        $exists = $t2->load(array('idMaterial'=>$this->tables['material']->id, 'idProjectType'=>$this->tables['material']->idProjectType));
        if(!$exists)
        {
            $t2->id = null;
        }
        $t2->idMaterial = $this->tables['material']->id;
        $t2->idProjectType = $this->tables['material']->idProjectType;
        $t2->store();
    }
}
