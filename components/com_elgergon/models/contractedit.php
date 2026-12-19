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
 
        
  class ElgergonModelContractEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        
        $data = new stdClass();
        $form = array();
        $form['contract'] = JForm::getInstance('contract', Utils::getDefaultFormPath() .'/contract.xml');
        $table = JTable::getInstance('contract');
        $id = $state->get('id');
        $idProjectState = $state->get('idProjectState', 0);
        $idProject = $state->get('idProject', 0);
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        if($id > 0 ) {
            $table->load($id);
            $form['contract']->bind($table);
        }
        else 
        {
            $form['contract']->setValue('idProjectState', null, $idProjectState);
            $form['contract']->setValue('idProject', null, $idProject);
            $query->select("stateComments ")
                ->from("#__elg_ergon_projects_projectsstates ps")
                ->where('id = ' . $idProjectState);
            $comments = $db->loadResult();
            $form['contract']->setValue('stateComments', null, $comments);
        }
        
        
        $query->clear();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        
        
       
        
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}
?>