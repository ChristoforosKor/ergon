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



class ElgergonModelProtocol extends JModelDatabase{ 
    function getState() 
    {
        $state = parent::getState();
        $id = $state->get('id', 0);
        $data = new stdClass();
        $data->protocol = null;
        $db = $this->getDb();
        $query = $db->getQuery(true);
        if($id > 0)
        {
            $query->clear();
            $query->select('p.id, p.idProject, p.idProjectState, p.protocolFile, p.protocolTitle, p.comments')
            ->from('#__elg_ergon_projectstates_protocol p')
            ->where("p.id = $id" );
            $db->setQuery($query);
            $data->protocol = $db->loadObject();
        }
        if($data->protocol == null )
        {
            $data->protocol = DataUtils::getNullProtocol();
        }
        $query->clear();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $data->protocol->idProject);
        $data->origin = 'protocol';
        $state->set('data', $data);
        return $state;
    }
}
?>