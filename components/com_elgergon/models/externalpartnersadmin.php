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
class ElgergonModelExternalPartnersAdmin extends JModelDatabase{ 
    function getState() 
    {
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('id, externalPartner, idPartnerType, ordering, telephone,  email, payday, overdue, insurance')
                ->from('#__elg_ergon_externalpartners')
                ->where('idPartnerType = 6');
        $state = parent::getState();
        $data= new stdClass();
        $data->partners = $db->loadObjectList();
        $state->set('data', $data);
        return $state;
    }
}