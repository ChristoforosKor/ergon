<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
   // require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
    jimport('joomla.filesystem.file');
    require JPATH_COMPONENT_SITE . '/models/modelsavestep2.php';
    require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Photos save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelFileEditSave extends ModelSaveStep2 //ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);  
        $idProjectsState = $state -> get('idProjectState');
        $idProject = DataUtils::getProjectByStateStep($this -> db, $idProjectsState);
        $proposalFile =  $state->get('proposalFile');
        if($proposalFile->name != ""):
            $this -> tables['proposal'] -> load($state->get('id'));
            $storeUrl = DataUtils::getFileBaseUrl() . "/files/$idProject";
            $this->tables['proposal']->proposalFile = $storeUrl . '/' . $proposalFile->name;
            if($this->tables['proposal']->store()):
                $this ->saveFile($storeUrl, $proposalFile);
                $this -> saveComments($this -> data -> proposal -> comments, $idProjectsState);
            else:
                $state->set('errors', $this -> tables['proposal'] -> getErrors());
            endif;
        endif;
    }
    
    private function saveFile($storeUrl, $proposalFile)
    {
        $storePlace = JPATH_SITE . "/$storeUrl"; 
        if($proposalFile->name != ""):
            JFile::upload($proposalFile->tmp_name,  $storePlace . '/' . $proposalFile->name);
        endif;
    }
    private function saveComments($comments, $idProjectsState)
    {       
        $projectState = JTable::getInstance('projects_projectsstates');
        $projectState -> load($idProjectsState);
        $projectState -> stateComments = $comments;
        $projectState -> store();
       
    }
}