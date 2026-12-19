<?php

    defined( '_JEXEC' ) or die( 'Restricted access' );
    jimport('joomla.filesystem.file');
    require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
    require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';
    require_once JPATH_COMPONENT_SITE .'/models/datautils.php';
    require_once JPATH_COMPONENT_SITE .'/models/filemake.php';
 
 /**
  * Save proposal discount.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  */
 
 class ElgergonModelFileMakeFT19 extends ElgergonModelFileMake
 { 
    
     function setState( Joomla\Registry\Registry  $state )
    {
        $template =  JPATH_SITE . '/media/com_elgergon/proposalstemplates/return_money.odt';
        $data = $this -> getFileData( $this ->getDb(), $state -> get('idProjectState', 0) );
        $fileDir  = DataUtils::getDirectory2Save( 'eshop', $data['idProject'] );
        $fileName= $this -> makeFile($template, $data, $fileDir);
        $dbDataStore = $this -> geDataProperties( $this ->getDb(), $state -> get('idProjectState', 0), $state -> get('idFileType', 0) );
        $dbDataStore['proposalFile'] = $fileName;
        $this -> storeDBRecord( $dbDataStore );
    }
    
     protected function getFileData($db, $idProjectState)
    {
        $query = $db -> getQuery(true);
        $query -> select ( "c.firstname, c.surname, p.id as idProject, c.vatNo, ps.id as idProjectState")
        -> from ( '#__elg_ergon_projects_projectsstates ps') 
        -> innerJoin ('#__elg_ergon_projects p on p.id = ps.idProject and ps.id = ' . $idProjectState )
        -> innerJoin ('#__elg_ergon_customers c on p.idCustomer = c.id');
        return $db -> setQuery ( $query ) -> loadAssoc();  
    }
    
    
    protected function makeFile($template, $data, $fileDir)
    {
        $tbs = new clsTinyButStrong;
        $tbs -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
        $tbs -> LoadTemplate($template, OPENTBS_ALREADY_UTF8);
        $tbs -> MergeField( 'customername', $data['firstname'] . ' ' . $data['surname'] );
        $tbs -> MergeField('retdate', date('d/m/Y') );
        $tbs -> MergeField('vatNo', data['vatNo'] );
        $fileName = $fileDir . '/return_' . $data['idProject'] . '.odt';
        $tbs -> Show( OPENTBS_FILE, $fileName);
        return $fileName;
    }    
    
}