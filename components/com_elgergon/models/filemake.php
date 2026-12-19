<?php

    defined( '_JEXEC' ) or die( 'Restricted access' );
    jimport('joomla.filesystem.file');
    require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
    require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';
    require_once JPATH_COMPONENT_SITE .'/models/datautils.php';
 
 /**
  * Save proposal discount.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  */
 
 class ElgergonModelFileMake extends JModelDatabase
 { 
     
  
    /**
     * 
     * @param type $data  Array with columns [idProjectState, idProject, proposalType,  idProposalType, idType, proposalFile]
     * @param type $fileName
     */
    protected function storeDBRecord( $data )
    {
      
        require_once JPATH_COMPONENT_SITE . '/models/proposalsave.php';
        $state = new JRegistry();
        $state -> set('subData', $data);
        $model = new ElgergonModelProposalSave();
        $model -> setState ( $state );
        
    }
    
    /**
     * Get properties associetes with this file type from db
     * @param type $db
     * @param type $idProjectState 
     * @param type $idFileType
     * @return AssociativeArray 
     */
    protected function geDataProperties( $db, $idProjectState, $idFileType )
    {
        $query = $db -> getQuery ( true );
        $query -> select ( 'p.id as idProject, ps.id as idProjectState, prt.proposalType as proposalTitle, prt.id as idProposalType')
        -> from ( '#__elg_ergon_projects_projectsstates ps') 
        -> innerJoin ('#__elg_ergon_projects p on p.id = ps.idProject and ps.id = ' . $idProjectState )
        -> innerJoin ('#__elg_ergon_proposaltype_projecttype ptpt on ptpt.idProjectType = p.idProjectType and idProposalType = ' . $idFileType )
        -> innerJoin('#__elg_ergon_proposaltype prt on ptpt.idProposalType = prt.id');
        return $db -> setQuery( $query ) -> loadAssoc();
    }
    
}