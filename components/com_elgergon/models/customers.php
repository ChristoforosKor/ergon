<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Customers model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


defined( '_JEXEC' ) or die( 'Restricted access' );
class ElgergonModelcustomers extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $inp = JFactory::getApplication()->input;
        $telephone = $inp->getString('telephone');
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("c.id,  c.firstname, c.surname, concat(c.surname, ' ', c.firstname) as fullname, cn.county, municipality, c.telephone, c.mobile, c.email")
                ->from('#__elg_ergon_customers c ')
                ->innerJoin('#__elg_geo_counties cn on c.idCounty = cn.id')
                ->innerJoin('#__elg_geo_municipalities mn on mn.id = c.idMunicipality')
                ->where("mobile  like " . $db->quote ('%' . $db->escape( $telephone ) . '%') . " or telephone  like " . $db->quote('%' . $db->escape( $telephone ) .  '%'))
                ->order('fullname');
        $db->setQuery($query);
        $data->set1 = $db->loadObjectList();
        $state->set('data', $data);
        return $state;
    }
}
?>