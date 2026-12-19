<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Appointment edit item html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelFinancialEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data =  new stdClass();
        $form = array();
        $form['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        
        $table = JTable::getInstance('projectsstates', 'Table');
        $idProjectState = $state->get('idProjectState');
       
        if(  $idProjectState > 0 ) {
            $table->load($idProjectState);
            $form['projectstate']->bind($table);

        }
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $state->set('data',$data);
        $state->set('forms',$form);
        return $state;
    }
}
?>