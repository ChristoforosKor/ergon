<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Phone call edit item html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelCallEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
      
        $data = new stdClass();
        $form = array();
        $form['call'] = JForm::getInstance('call', Utils::getDefaultFormPath() .'/call.xml');
        $table = JTable::getInstance('calls','Table');
        $id = $state->get('id');
        if($id > 0 ) {
            $table->load($id);
            $data->dataCalls = $table;
            $form['call']->bind($table);
        }
       $idProjectState = $state->get('idProjectState', 0);
        $idProject = $state->get('idProject', 0);
        
        if($idProjectState >  0 )
        {
            $form['call']->setFieldAttribute('idProjectState', 'type', 'hidden');
            $form['call']->setValue('idProjectState', null, $idProjectState);
        }
        else 
        {
            $form['call']->setFieldAttribute('idProjectState', 'filter', $idProject);
        }
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}
?>