<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require_once __DIR__ . '/datautils.php';
 /**
  * Protocols model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */



class ElgergonModelProtocols extends JModelDatabase{ 
    function getState() 
    {
        $state = parent::getState();
        $idProjectState =  $state->get('idProjectState', 0);
        $idProject = $state->get('idProject');
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select('p.id, p.idProject, p.idProjectState, p.protocolFile, p.protocolTitle, p.comments')
                ->from('#__elg_ergon_projectstates_protocol p')
                ->innerJoin('#__elg_ergon_projects_projectsstates ps on p.idProjectState= ps.id')
                ->where("ps.id = $idProjectState" );
     
        $db->setQuery($query);
        $data->protocols = $db->loadObjectList();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $query->clear();
        $state->set('data', $data);
        return $state;
    }
}
?>