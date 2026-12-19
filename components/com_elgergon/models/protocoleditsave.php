<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
   // require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
    jimport('joomla.filesystem.file');
     require 'modelsavestep.php';
 /**
  * Photos save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelProtocolEditSave extends ModelSaveStep //ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);  
        $storeUrl = 'images/elgergon/protocols';
        $storePlace = JPATH_ROOT . '/' . $storeUrl;
        $protocolFile =  $state->get('protocolFile');
       
        if($protocolFile->name != "")
        {
             $this->tables['protocol']->protocolFile = $storeUrl . '/' . $protocolFile->name;
        }
        $this->tables['protocol']->id = $state->get('id');
        $res = $this->tables['protocol']->store();
        
        if(!$res)        {
             
             $state->set('errors', $this->tables['protocol']->getErrors());
        }
        else
        {
            if($protocolFile->name != "")
            {
                JFile::upload($protocolFile->tmp_name,  $storePlace . '/' . $protocolFile->name);
            }
            
            if($this->tables['protocol']->comments != '')
            {
                $projectState = JTable::getInstance('projectsstates','Table');
                $projectState->load($state->get('idProjectState'));
                $projectState->stateComments = $this->tables['proposal']->comments;
                $projectState->store();
            }
           
        }
    }
}
?>