<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';

 /**
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelContractMakefile extends JModelDatabase
 { 
    function setState(JRegistry $state) 
    {
        $idProjectState = $state -> get('idProjectState');
        $project = DataUtils::getPojectDataForDocs( $this->getDb(), $idProjectState );
        $table = JTable::getInstance('contract');
        $table -> idProject = $project['idProject'];
        $res =  $table -> load( ['idProject' => $project['idProject'] ] ); 
        if($res === false):
            $table -> id = null;
            $idFileType = $state->get('idFileType');
            if($idFileType == 1):
                $table -> warrantyFile = DataUtils::makeWarranty($this->getDb(), $project, 15);
                $table -> idProject = $project['idProject'];
                $table -> store();
            else:
                $tbs = new clsTinyButStrong;
                $tbs -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
                
                DataUtils::constructionPath($tbs, $this ->getDb(), $idProjectState, $project);
            endif;
          
        endif;
    }
}