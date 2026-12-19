<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Gutter data model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/models/datautils.php';

class ElgergonModelDataThermalPump extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $idProjectState = $state->get('idProjectState');
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query 
            -> select('z.type, z.area, z.capacity, d.price_id, d.type_id')
            -> from('#__elg_ergon_projectstates_data_thermalpump d')
            -> innerJoin('#__elg_thermalpump z on d.price_id = z.id')
            ->where('idProjectState = ' . $idProjectState);
        $data -> thermalpump =     $db -> loadAssoc();
        if ( $data -> thermalpump['type_id'] == 2):
            $data -> thermalpump['action'] = 'Διπλής Δράσης';
        elseif( $data -> thermalpump['type_id'] == 3) :
            $data -> thermalpump['action'] = 'Τριπλής Δράσης';
        else: 
            $data -> thermalpump['acton'] = '';
        endif;
        $query->clear();    
        $query -> select('idProject') -> from('#__elg_ergon_projects_projectsstates') -> where ( 'id=' . $idProjectState);
        $idProject =  $db ->loadResult();
        $query -> clear();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
      
        $data->dataFooter = DataUtils::getDataFooterView($db, $idProjectState, '#__elg_ergon_projectstates_data_thermalpump');
          $data -> thermalCommon = DataUtils::getThermalCommon( $db, $idProjectState );
        //$state = DataUtils::getHypsometriesForProjectType($db, $idProjectState, $state);
        $state->set('data', $data);
        return $state;
    }
}
