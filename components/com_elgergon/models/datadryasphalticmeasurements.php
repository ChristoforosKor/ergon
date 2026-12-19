<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Dry asphaltic data model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */



class ElgergonModelDataDryAsphaltic extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $idProjectState = $state->get('idProjectState');
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $data->photos = DataUtils::getProjectStatePhotos($db, $query, $idProjectState);
        $hypsometries = CommonUtils::getObjectListGrouped(DataUtils::getHyspometriesList($db, $idProjectState ), "idHypsometryType");
        foreach($hypsometries as $key=>$value)
        {
           $state->set( DataUtils::mapHypsometriesTypesNames($key), $value);
        }
        unset($key);
        unset($value);
        $state->set('data', $data);
        
        return $state;
    }
}
?>