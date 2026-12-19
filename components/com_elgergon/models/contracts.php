<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require_once __DIR__ . '/datautils.php';
 /**
  * Proposals model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */



class ElgergonModelContracts extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $idStep = $state->get('idStep', 90);
     
        $idProject = $state->get('idProject', 0 );
        $query->clear();
        $query->select("c.id, c.idProject, c.idProjectState, c.contractFile, c.warrantyFile, c.supportDateStart, c.supportDateFinish, c.supportDateStudy, c.supportFileStudy, ps.stateComments, idProjectStep")
                ->from('#__elg_ergon_projectstates_contract c')
                ->innerJoin('#__elg_ergon_projects_projectsstates ps on c.idProject= ps.idProject and c.idProject = ' . $idProject . ' and idProjectStep = ' . $idStep)
                ->where('c.idProject = ' . $idProject );
     
        $db->setQuery($query);
      
        $data->set1 = $db->loadObjectList();
        $query->clear();
        
        $query->select('ps.idProject, il.labor')
                ->from('#__elg_ergon_projects_projectsstates ps')
                ->innerJoin('#__elg_ergon_projects p on ps.idProject = p.id  and ps.id = ' . $idProject)
                ->innerJoin('#__elg_ergon_insurancelabor_projecttype ipt on p.idProjectType = ipt.idProjectType')
                ->innerJoin ('#__elg_ergon_insurancelabor il on il.id = ipt.idLabor');
        $data->set2 = $db->loadObjectList();        
        
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        //$form = array();
        //$form['contract'] = JForm::getInstance('contract', Utils::getDefaultFormPath() .'/contract.xml');
        //if(count($data->set1) ==0) {
            //$form = array();
            //$form['contract'] = JForm::getInstance('contract', Utils::getDefaultFormPath() .'/contract.xml');
      //  $data->forms = $form;
        //}
        $state->set('data', $data);
        return $state;
    }
}
?>