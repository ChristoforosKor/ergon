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
 
        
  class ElgergonModelProposalEdit extends JModelDatabase{ 
       
    
    function getState() {
        $state = parent::getState();
        
        $data = new stdClass();
        $form = array();
        $form['proposal'] = JForm::getInstance('proposal', Utils::getDefaultFormPath() .'/proposal.xml');
        $table = JTable::getInstance('proposal');
        $id = $state->get('id');
        $idProjectState = $state->get('idProjectState', 0);
        $idProject = $state->get('idProject', 0);
        if($id > 0 ) {
            $table->load($id);
            $form['proposal']->bind($table);
        }
        else 
        {
            $form['proposal']->setValue('idProjectState', null, $idProjectState);
            $form['proposal']->setValue('idProject', null, $idProject);
        }
        
        
        $db = $this -> getDb();
        $query = $db->getQuery(true);
        $data -> projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $query -> clear();
        $query -> select("firstName, surname , concat(mobile, ' ',  telephone) as telephone, p.id, c.vatNo, c.taxOffice, c.email, c.zipCode, m.municipality as customerCity, c.address as customerAddress"
                . ",pr.profession, mp.municipality as projectCity, p.projectAddress")
                -> from("#__elg_ergon_customers c")
                -> innerJoin("#__elg_ergon_projects p on c.id = p.idCustomer and p.id = " . $idProject)
                -> innerJoin ('#__elg_geo_municipalities m on c.idMunicipality = m.id ')
        -> innerJoin ('#__elg_geo_municipalities mp on p.idMunicipalityProject = mp.id')
        ->leftJoin(' #__elg_ergon_profession pr on c.idProfession = pr.id');
        $data -> proposalData = $db->loadObject();
        $data -> projectData = $this -> getProjectData($db, $this -> getProjectType($db, $idProject), $idProject);
        $state -> set('data', $data);
        $state -> set('forms',$form);
        return $state;
    }
    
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
    
    
   
    
    
}

