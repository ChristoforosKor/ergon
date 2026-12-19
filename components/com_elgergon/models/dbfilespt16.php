<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 require_once JPATH_COMPONENT_SITE . '/models/dbfiles.php';
 
 /**
  * Model for storing files records in the database.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelDBFilesPT16 extends ElgergonModelDBFiles
 { 

    function setState(JRegistry $state)
    {
        $idProjectsState = $state -> get('id');
        $data = $this -> getData($this -> getDb(), $idProjectsState);
        $method = 'storeStep' . $data['idProjectStep'];
        if (method_exists($this, $method)):
            $this -> $method($this -> getOldData($idProjectsState), $data, $state -> get('dir'));
        endif; 
        parent::setState($state);
    }
    
    
    private function getData($db, $idProjectState)
    {
        return $db -> setQuery("select id as idProjectsState, idProject, idProjectStep from #__elg_ergon_projects_projectsstates where id = $idProjectState") -> loadAssoc();
    }
    
      
    private function getOldData($idProjectsState)
    {
      return $this -> getDb() -> setQuery("select id idProject, idProjectState, proposalFile as filePath, proposalSheet, proposalTitle as fileTitle, comments, isSelected, idProposalType as idFileType, idProposalRank from #__elg_ergon_projectstates_proposals where idProjectState = $idProjectsState" ) -> loadAssocList();
    }
    
    private function createFileName($prefix, $id, $time = null)
    {
        if($time == null):
            $time = date('Ymd');
        endif;
        return $prefix . '_' . $time . '_' . $id;
    }
    
    private function storeStep7($oldData, $newData, $dir)
    {
        $table = JTable::getInstance('proposal');
        $fileTypes = [DataUtils::$FILE_TYPE_PRIVATE_AGREEMENT, DataUtils::$FILE_TYPE_RENT_MOBILE];
        foreach($oldData as $item):
            if( ($key= array_search($item['idFileType'], $oldData)) !== false):
                unset($fileTypes[$key]);
            endif;
        endforeach;
        unset($item);
        foreach($fileTypes as $item):
            if ($item == DataUtils::$FILE_TYPE_PRIVATE_AGREEMENT):
                $typeName = 'agreement';
            elseif ($item == DataUtils::$FILE_TYPE_RENT_MOBILE):
                $typeName = 'rent';
            else:
                $typeName = '';
            endif;
            $table -> id = null;
            $table -> idProjectState = $newData['idProjectsState'];
            $table -> idProject = $newData['idProject'];
            $table -> proposalTitle = $this -> createFileName($typeName,  $newData['idProject']);
            $table -> proposalFile = self::getUrlPath('files', $table -> idProject) . '/'  . $table -> proposalTitle . '.odt' ;
            $table -> proposalSheet = '';
            $table -> idProposalType = $item;
            $table -> idProposalRank = 0;
            $table -> store();
        endforeach;
        unset($item);
    }    
    
    function getState()
    {
        $state = parent::getState();
        $state -> set('data', ['files' => $this -> getOldData($state -> get('id'))]);
        return $state;
    }
}