<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Stamped Floor edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelAfterSalessEdit extends JModelDatabase{ 
  
      
    protected $formName;
    protected $tableName;
   
      
    public function getState() {
       $state = parent::getState();
      
       $table = JTable::getInstance($this->tableName);        
       $data = new stdClass();
       $forms = array();
       $forms[$this->formName] = JForm::getInstance($this->formName, Utils::getDefaultFormPath() . '/' . $this->formName . '.xml');
       $id = $state->get('id',0);
       $idProjectState = $state->get('idProjectState', 0);
       
       $db = $this->getDb();
       $query = $db->getQuery(true);
       $db->setQuery($query);
       $query->select("idProject")->from("#__elg_ergon_projects_projectsstates")->where("id = " . $state->get('idProjectState', 0));
       $idProject = $db->loadResult();  
       $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
       if($id > 0 ) {
            $table->load($id);
            $forms[$this->formName]->bind($table);
        }
        else 
        {
            $forms[$this->formName]->setValue('idProjectState', null, $idProjectState);           
        }     
        $state->set('data', $data);
        $state->set('forms', $forms);
        return $state;
    }    
}
?>