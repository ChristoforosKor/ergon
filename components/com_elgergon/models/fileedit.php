<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Fiel edit item model.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
class ElgergonModelFileEdit extends JModelDatabase
{ 
       
    
    function getState() {
        $state = parent::getState();
        
        $data = new stdClass();
        $form = array();
        $form['proposal'] = JForm::getInstance('proposal', Utils::getDefaultFormPath() .'/proposal.xml');
        $table = JTable::getInstance('proposal');
        $id = $state->get('id');
        $idProjectsState = $state->get('idProjectState', 0);
        $idProject = $state->get('idProject', 0);
        $db = $this -> getDb();
        if($id > 0 ):
            $table->load($id);
            $form['proposal']->bind($table);
            $comments = $db -> setQuery("select stateComments from #__elg_ergon_projects_projectsstates where id = $idProjectsState")-> loadResult();
            $form['proposal'] -> setValue('comments', null, $comments);
        else: 
            $form['proposal']->setValue('idProjectState', null, $idProjectsState);
            $form['proposal']->setValue('idProject', null, $idProject);
        endif;       
        $query = $db->getQuery(true);
        $data -> projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $query -> clear();
        /**
        $query -> select("firstName, surname , ifNull(mobile, telephone) as telephone, p.id")
                -> from("#__elg_ergon_customers c")
                -> innerJoin("#__elg_ergon_projects p on c.id = p.idCustomer and p.id = " . $idProject);
        
         * //$data -> proposalData = $db->loadObject();
         */
        // $data -> projectData = $this -> getProjectData($db, $this -> getProjectType($db, $idProject), $idProject);
        $state -> set('data', $data);
        $state -> set('forms',$form);
        return $state;
    }
    
    
    /**
    private function getProjectType($db, $idProject)
    {
        return $db -> setQuery("select idProjectType from #__elg_ergon_projects where id = $idProject") -> loadResult();
    }
    
    private function getProjectData($db, $idProjectType, $idProject)
    {
        $method = 'getPData' . $idProjectType;
        if(method_exists($this, $method)):
          return $this -> $method($db, $idProject);
        else:
            return [];
        endif;
    }
    
    
    private function getPData16($db, $idProject)
    {
        $res = [];
        $res[]  =   $db -> setQuery("select dt.areaSection, oldLamp, m.code, hourPerDay, dayPerYear, oldWatt, newWatt, lampBase, quantity, d.wattCost, (hourPerDay * dayPerYear * quantity) as hoursQuantity  
            from #__elg_ergon_projects_projectsstates p 
            inner join #__elg_ergon_projectstates_data_lamp d on p.id = d.idProjectState and p.idProject = $idProject
            inner join #__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp
            inner join #__elg_ergon_material m on dt.idNewLamp = m.id order by dt.areaSection") -> loadAssocList();
        
        $res[]  =   $db -> setQuery("select m.code, m.material, dt.newWatt, m.unitPrice, quantity, sum(dt.quantity * m.unitprice) as cost 
                    from #__elg_ergon_projects_projectsstates ps  
                    inner join #__elg_ergon_projectstates_data_lamp d on d.idProjectState = ps.id and ps.idProject = $idProject
                    inner join #__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp 
                    inner join #__elg_ergon_material m on dt.idNewLamp = m.id  
                    group by m.code, m.material, d.wattCost, dt.newWatt, m.unitPrice") -> loadAssocList();
        return $res;        
    }
    **/
    
}

