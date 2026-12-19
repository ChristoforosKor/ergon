<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
   // require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
    jimport('joomla.filesystem.file');
     require 'modelsavestep2.php';
 /**
  * Photos save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelContractEditSave extends ModelSaveStep2 //ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);  
        $storeUrl = 'images/elgergon/contracts';
        $storePlace = JPATH_ROOT . '/' . $storeUrl;
        $contractFile =  $state->get('contractFile');
        $warrantyFile =  $state->get('warrantyFile');
        
        
        //$fileExt1 = strtolower(JFile::getExt($proposalFile->name));
        //$fileExt2 = strtolower(JFile::getExt($proposalSheet->name));
        
        if($contractFile->name != "")
        {
             $this->tables['contract']->contractFile =  $contractFile->name;
              
        }
        if($warrantyFile->name != "")
        {
             $this->tables['contract']->warrantyFile = $warrantyFile->name;
        }
        
        $this->tables['contract']->id = $state->get('id');
        if($this->tables['contract']->idProjectState == 0)
        {
            $this->tables['contract']->idProjectState = null;
        }
        $res = $this->tables['contract']->store();
        
        if(!$res)
        {
             
             $state->set('errors', $this->tables['contract']->getErrors());
        }
        else
        {
            if($contractFile->name != "")
            {
                JFile::upload($contractFile->tmp_name,  $storePlace . '/' . $contractFile->name);
            }
            if($warrantyFile->name != "")
            {
                JFile::upload($warrantyFile->tmp_name,  $storePlace . '/' . $warrantyFile->name);
            }
            if($this->tables['contract']->stateComments != '')
            {
                $projectState = JTable::getInstance('projectsstates','Table');
                $projectState->load($state->get('idProjectState'));
                $projectState->stateComments = $this->tables['contract']->comments;
                $projectState->store();
            }
        }
    }
}
?>