<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Proposal edit item html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelProtocolEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        
        $data = new stdClass();
        $form = array();
        $form['protocol'] = JForm::getInstance('protocol', Utils::getDefaultFormPath() .'/protocol.xml');
        $table = JTable::getInstance('protocol');
        $id = $state->get('id');
        $idProjectState = $state->get('idProjectState', 0);
        $idProject = $state->get('idProject', 0);
        if($id > 0 ) {
            $table->load($id);
          //  $data->dataCalls = $table;
            $form['protocol']->bind($table);
        }
        else 
        {
            $form['protocol']->setValue('idProjectState', null, $idProjectState);
            $form['protocol']->setValue('idProject', null, $idProject);
        }
        
        
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $query->clear();
//        $query->select("firstName, surname , ifNull(mobile, telephone) as telephone, p.id")
//                ->from("#__elg_ergon_customers c")
//                ->innerJoin("#__elg_ergon_projects p on c.id = p.idCustomer and p.id = " . $idProject);
//        $data->proposalData = $db->loadObject();
        
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}
?>