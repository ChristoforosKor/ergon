<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave2.php';
    jimport('joomla.filesystem.file');
 /**
  * Photos save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelPacketDelete extends ModelSave2
 { 
    function setState(JRegistry $state) {
        parent::setState($state);  
        $id = $state->get('id');
        $res = $this->tables['implementationpacket']->delete($id);
        if(!$res)
        {
             $state->set('errors', $this->tables['implementationpacket']->getErrors());
        }
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $query->clear();
        $db->setQuery($query);
        $query->delete('#__elg_ergon_projectstates_implementation_material')->where('idPacket=' . $id);
        $db->execute();
    }
}