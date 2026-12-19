<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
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
 
 class ElgergonModelProposalEditSave extends ModelSaveStep2//ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);  
        $state->set('canGoForward', false);
        $inp = JFactory::getApplication()->input;
        if($inp->getInt('completed', 0) == 1)
        {
            $projectState = JTable::getInstance('projectsstates','Table');
            $projectState->load($state->get('idProjectState'));
            $projects = JTable::getInstance('projects','Table');
            $projects->load($projectState->idProject);       
            DataUtils::saveStep(47,  $projectState, $state, $projects);
            $notifier =  NotificatorImmediatelyFactory::getNotificator($projectState->id);
            if( $notifier !== null ) {            
                $notifier->sendMails();
            }
            $state->set('completed', 1);
            parent::setState($state);
            return;
        }
        
        $storeUrl = 'images/elgergon/files';
        $storePlace = JPATH_ROOT . '/' . $storeUrl;
        $proposalFile =  $state->get('proposalFile');
        $proposalSheet =  $state->get('proposalSheet');
        
        if($proposalFile->name != "")
        {
             $this->tables['proposal']->proposalFile = $storeUrl . '/' . $proposalFile->name;
        }
        if($proposalSheet->name != "")
        {
             $this->tables['proposal']->proposalSheet = $storeUrl . '/' . $proposalSheet->name;
        }
        
        $this->tables['proposal']->id = $state->get('id');
        $res = $this->tables['proposal']->store();
        
        if(!$res)
        {
             
             $state->set('errors', $this->tables['photos']->getErrors());
        }
        else
        {
            if($proposalFile->name != "")
            {
                JFile::upload($proposalFile->tmp_name,  $storePlace . '/' . $proposalFile->name);
            }
            if($proposalSheet->name != "")
            {
                JFile::upload($proposalSheet->tmp_name,  $storePlace . '/' . $proposalSheet->name);
            }
            if($this->tables['proposal']->comments != '')
            {
                $projectState = JTable::getInstance('projectsstates','Table');
                $projectState->load($state->get('idProjectState'));
                $projectState->stateComments = $this->tables['proposal']->comments;
                $projectState->store();
            }
           
        }
    }
}