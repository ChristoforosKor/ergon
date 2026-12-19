<?php
/**
 * @copyright (c) 2013, e-logism's ergon.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
   // require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
    jimport('joomla.filesystem.file');
     require 'modelsavestep.php';
 /**
  * Sheet save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelSheetEditSave extends ModelSaveStep //ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);  
        $id = $state->get('id');
        $idProject = $state->get('idProject');
        $idProjectState =  $state->get('idProjectState');
       // if($id > 0)
       // {
       //     $this->tables['sheet']->load($id);
           // $this->tables['proposal']->id = $this->tables['sheet']->idProposal;
       // }
       // else 
       // {
            $this->tables['sheet']->idProject = $idProject;
            $this->tables['sheet']->idProjectState = $idProjectState;
           // $this->tables['proposal']->idProjectState = $idProjectState;
       // }
        
        //$this->tables['proposal']->id = null;
       // $this->tables['proposal']->idProjectState = null;
       // $this->tables['proposal']->idProject = $idProject;
       // $res = $this->tables['proposal']->store();
//        if(!$res)
//        {
//             $state->set('errors', $this->tables['proposal']->getErrors());
//        }
//        else
//        {
           // $idProposal = $this->tables['proposal']->id;
            //$this->tables['sheet']->idProposal = $idProposal;
            $storePlace = JPATH_ROOT . '/images/elgergon/files';
            $sheet =  $state->get('sheet');
            $fileExt2 = strtolower(JFile::getExt($sheet->name));
            if($fileExt2 != '' || $this->tables['sheet']->id >0 )
            {
                $res = $this->tables['sheet']->store();
                if(!$res)
                {
                    $state->set('errors', $this->tables['sheet']->getErrors()); 
                }
                else
                {
                    if($fileExt2 != '')
                    {
                        $originalFile =  $storePlace  . '/sheet_' . date('Ymd') . '_' . $idProjectState . '_' . $this->tables['sheet']->id  ;
                        JFile::upload($sheet->tmp_name, $originalFile . '.' . $fileExt2);   
                        $this->tables['sheet']->sheet = $originalFile . '.' . $fileExt2;
                        $this->tables['sheet']->store();
                    }
                    $projectState = JTable::getInstance('projectsstates','Table');
                    $projectState->load($idProjectState);
                    $projects = JTable::getInstance('projects','Table');
                    $projects->load($idProject);
                    $this->saveStep(10,  $projectState, $state, $projects);
                } 
                
             
               
             
                
                 
//            }
        }
    }
    
        
        
        //$fileExt1 = strtolower(JFile::getExt($proposalFile->name));
        
         
      
        
       
      //  $res = $this->tables['proposal']->store();
        //if(!$res)
        //{
             
    //  /       $state->set('errors', $this->tables['photos']->getErrors());
     //   }
      //  else 
     //   {
//            $id= $this->tables['proposal']->id;
//            if($fileExt1 != '')
//            {
//                $originalFile =  $storePlace  . '/proposal_' . $id  ;
//                JFile::upload($proposalFile->tmp_name, $originalFile . '.' . $fileExt1);   
//                $this->tables['proposal']->proposalFile = $originalFile . '.' . $fileExt1;
//                
//            }
//            if($fileExt2 != '')
//            {
//                $originalFile =  $storePlace  . '/sheet_' . $id  ;
//                JFile::upload($proposalSheet->tmp_name, $originalFile . '.' . $fileExt2);   
//                $this->tables['proposal']->proposalSheet = $originalFile . '.' . $fileExt2;
//            }
//        }
//        $this->tables['proposal']->store();
       
        
        
//        $projectState = JTable::getInstance('projectsstates','Table');
//        $projectState->load($this->tables['proposal']->idProjectState);
//        $projects = JTable::getInstance('projects','Table');
//        $projects->load($projectState->idProject);
      
       // $this->saveStep(6,  $projectState, $state, $projects);
     
   // }
}
?>