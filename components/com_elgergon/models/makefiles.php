<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/models/dbfiles.php';
 /**
  * Modle for makeing files.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelMakeFiles extends JModelDatabase
 { 
    public static function getBaseFilePath() 
    {
        return ;
    }
    
    function setState(JRegistry $state) {
        $pD = $this ->getProjectState($this ->getDb(), $state -> get('id'));
        $state -> set('idProject', $pD['id']);
        if (file_exists(JPATH_COMPONENT_SITE . '/models/makefilespt' . $pD['idProjectType'] . '.php')):
            include_once JPATH_COMPONENT_SITE . '/models/makefilespt' . $pD['idProjectType'] . '.php';
            $modelClass = Utils::COMPONENT_NAME . 'ModelMakeFilesPt' . $pD['idProjectType'];
            $model =  new $modelClass();
            $state -> set('idProjectType', $pD['idProjectType']);
            $model -> setState($state);
        endif;    
          
        parent::setState($state);
    }
    
    
    private function getProjectState($db, $idProjectsState)
    {
        return $db -> setQuery("select p.id, p.idProjectType from #__elg_ergon_projects_projectsstates ps inner join #__elg_ergon_projects p on  ps.idProject = p.id and ps.id = $idProjectsState ") -> loadAssoc();
    }
    
    protected function makeProjectFilesDir($idProject)
    {
        $dir = JPATH_SITE . '/' . ElgergonModelDBFiles::getBaseUrl() . '/' . $idProject;
         if(!file_exists($dir)):
            mkdir($dir);
        endif;
        return $dir;
    }
}