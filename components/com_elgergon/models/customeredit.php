<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Project Item html view.
  * @package e-logism.ergon.
  * @subpackage site.models.
  * @author Christoforos J. Korifidis.
  * 
  */
 defined( '_JEXEC' ) or die( 'Restricted access' );
        
  class ElgergonModelCustomerEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $table = JTable::getInstance('customers','Table');
        $id = $state->get('id');
        
        if( $id > 0 ) {
            $table->load($id);
            $state->set('data', $table);
        }
        $form = array();
        $form['customer'] = JForm::getInstance('customer', Utils::getDefaultFormPath() .'/customer.xml');
        $form['customer']->bind($state->get('data'));
        $state->set('forms',$form);
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $query->select("id, municipality, idCounty")->from("#__elg_geo_municipalities")->order('idCounty, municipality');
        $db->setQuery($query);
        $state->set('municipalities', $db->loadRowList());
        return $state;
    }
}
?>