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
class ElgergonModelExternalPartnersAdminItem extends JModelDatabase{ 
    function getState() 
    {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('id, externalPartner, telephone,  email, payday, overdue, insurance')
                ->from('#__elg_ergon_externalpartners')
                ->where('id = ' . $state->get('id'));
        
        $data= new stdClass();
        $data->partner = $db->loadObject();
        $state->set('data', $data);
        return $state;
    }
}