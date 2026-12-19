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
class ElgergonModelMaterialsAdmin extends JModelDatabase{ 
    
    
    public function getState() 
    {
        $state = parent::getState();
        $sCode = $state -> get('sCode', '');
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        
        $query -> select("distinct m.id, pt.idProjectType, code, material, m.language, idUnit, mu.materialunit, unitprice,prt.projectType, m.unitPriceBuy")
                -> from("haedf_elg_ergon_material m INNER JOIN haedf_elg_ergon_materialunit mu on m.idUnit = mu.id and m.code like '%$sCode%'")
                -> innerJoin('haedf_elg_ergon_material_projecttype pt on m.id = pt.idMaterial')
                -> innerJoin('haedf_elg_ergon_projecttypes prt on pt.idProjectType = prt.id')
                -> order ('pt.idProjectType, prt.ordering, material');
        /**
        $query->select('m.id, pt.idProjectType, code, material, m.language, idUnit, mu.materialunit, unitprice,prt.projectType, m.unitPriceBuy')
                -> from('#__elg_ergon_material m')
                -> innerJoin('#__elg_ergon_materialunit mu on m.idUnit = mu.id' .( $sCode != '' ? " and m.code like '%$sCode%' ": '') )
                -> innerJoin('#__elg_ergon_material_projecttype pt on m.idProjectType = pt.id ' . (DataUtils::isLampManager() ? ' and pt.id = 16' : ''))
                -> innerJoin('#__elg_ergon_projecttypes prt on pt.idProjectType = prt.id ')
                -> order('pt.idProjectType, prt.ordering, material');
                **/
       
        $data= new stdClass();
        $data->materialsadmin = $db->loadObjectList();
        $state->set('data', $data);
        return $state;
    }
}