<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgergonModelMaterialsAdminItem extends JModelDatabase{ 
    function getState() 
    {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('m.id, pt.projectType, code, material, m.language, idUnit, mu.materialunit, unitprice')
                ->from('#__elg_ergon_material m')
                ->innerJoin('#__elg_ergon_materialunit mu on m.idUnit = mu.id')
                ->leftJoin('#__elg_ergon_projecttypes pt on m.idProjectType = pt.id')
               ->where('m.id=' . $state->get('id'));
        //echo $query->dump();     
        $data= new stdClass();
        $data->material = $db->loadObject();
        $state->set('data', $data);
        return $state;
    }
}