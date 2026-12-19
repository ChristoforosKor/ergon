<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Models that inserts uploaded photos of step implementation.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
class ElgergonModelImportStepPhotos extends JModelDatabase{ 
    private $matched = 0;
    function getState() {
        $old_track = ini_set('track_errors', '1');
        set_time_limit(300);
        $this->matched = 0;
        ini_set('memory_limit','256M');
        JTable::addIncludePath(JPATH_ADMINISTRATOR . '/components/com_elgergon/models/tables/');
        $photoTable = JTable::getInstance('photos','Table');
        $input = JFactory::getApplication()->input;
        $deepFolder = $input->getWord('fld', 'projectstep');
        $needFinished = $input->getInt('nf', 1); 
        $folderPath = JPATH_SITE . '/images/elgergon/uploaded/' . $deepFolder;
        
        
        $files = scandir($folderPath);
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);
        $db->setQuery($query);      
        foreach($files as $projectFolder): //PROJECTS
        echo '--->' . $projectFolder;
            $projectPath =  "$folderPath/$projectFolder";
            if(is_dir($projectPath) && $projectFolder != "." && $projectFolder != "..") {
                if($needFinished == 0 || file_exists("$projectPath/finishedData.txt")) {
                    JLog::add('Importing from project folder' . $projectFolder, JLog::INFO, 'importstepphotos');
                    $query = $db->getQuery();
                    $query->clear();
                    $query->select('p.id, p.idProjectType , ps.projectStep, ps.stepCode, ps.id as idProjectStep')
                    ->from('#__elg_ergon_projects p')
                    ->innerJoin("#__elg_ergon_projectsteps ps on ps.stepCode like case p.idProjectType 
                                    when 1 then 'ΘΔΩ%' 
                                    when 2 then 'ΘΠΡ%' 
                                    when 4 then 'ΣΥΠ%'
                                    when 5 then 'ΥΔΡ%'
                                    when 6 then 'ΣΑΜ%'
                                    when 7 then 'ΥΔΑ%'
                                    when 8 then 'ΣΤΔ%'
                                    when 9 then 'ΣΑΜ%'
                                    when 15 then 'ΣΒΔ%'
                                    end and ps.idStepType = 2")
                    ->where("p.id=$projectFolder")
                    ->order("stepCode");
                    //$dbg = $query->dump();
                    $projectSteps = $db->loadObjectList();
                    
                    $steps = scandir("$projectPath");
                    $zipFile = JPATH_SITE . '/images/elgergon/imported/ps' . $projectFolder . '_' . date('Ymd_His') . '.zip';
                    CommonUtils::zip($projectPath, $zipFile);   
echo 'ok1';                    
                    foreach($steps as $step):
                        if(is_dir("$projectPath/$step" ) && $step != "." && $step != ".."):
                            // fix for ydroroes where we have delete one step and there is only step id:42 but in tablet stil exists both stpes
                            if($projectSteps[0] -> idProjectType == 5 ):
                                $item = new stdClass();
                                $item -> idProjectType = 5;
                                $item -> projectStep = $projectSteps[0] -> projectStep;
                                $item -> stepCode = 'ΥΔΡ02';
                                $item -> idProjectStep = 42;
endif;
echo 'ok2';
                            if(array_key_exists($step - 1, $projectSteps)):
                                $idProjectStep = $projectSteps[$step -1]->idProjectStep;
                                $query = $db->getQuery();
                                $query->clear();
                                $query->select('id')->from('#__elg_ergon_projects_projectsstates')
                                        ->where("idProject = $projectFolder and idProjectStep = $idProjectStep and idProjectStepState not in (4, 5)")
                                        ->order('id desc');
				$idProjectProjectState = $db->loadResult();
				echo 'ok3';
                                if($idProjectProjectState == null):
				echo 'ok4';       
					JLog::add("ProjectStep type  $idProjectStep  not found in implemented project steps of project $projectFolder",  JLog::ERROR, 'importerphotosstep');
				else:
				echo 'ok5';
                                    $this->storeImage("$projectPath/$step", $idProjectProjectState, $photoTable);
                                endif;                            
                            else:
                                JLog::add("ProjectStep order  $step  not found in project type of project $projectFolder",  JLog::ERROR, 'importerphotosstep');
                            endif;
                        endif;                               
                    endforeach;
unset($step);          
echo 'ok9';
                    CommonUtils::deleteDirIfEmpty($projectPath, ['finishedData.txt']);
                }                
            }            
        endforeach;
        unset($projectFolder);
        $state= new JRegistry();
        $state->set('mathed', $this->matched);
        ini_set('track_errors', $old_track);
        return $state;
    }
    
    
    public function storeImage($stepFolder, $idProjectProjectState, $photoTable)
    {
       
        $storePlace = JPATH_SITE . '/images/elgergon';
        $photo = new stdClass();
        $photo->idProjectState = $idProjectProjectState;
        $images = scandir($stepFolder);
        foreach($images as $image) {
            $photo->idPhotoType = 117;
            if($image != '..' && $image != '.')
            {
                $originalFile =  $stepFolder . '/' . $image;
                $imageSize = filesize($originalFile);
               
                if($imageSize > 0)
                {
                    $dot = strrpos($image, '.') + 1;
                    $fileExt = substr($image, $dot);
                    if($fileExt != '')
                    {
                        $photo->photoExt = $fileExt;
                        $photoTable->bind($photo);
                        $res = $photoTable->store();
                        if(!$res)
                        {
                            $errors =  $photoTable->getErrors();
                            $err = '';
                            foreach($errors as $error)
                            {
                                $err .= $error->getMessage();
                            }
                            unset($error);
                        }
                        else 
                        {


                            $id= $photoTable->id;

                            try
                            {                    
                                CommonUtils::resizeImage($originalFile, $storePlace  . '/' . $id . '_thumb.' . $fileExt, 150, 100);
                                //CommonUtils::resizeImage($originalFile, $storePlace  . '/' . $id .  '_med.' . $fileExt , 400, 300);
                                $largeImage = $storePlace  . '/' . $id . '_large.' . $fileExt;
                                CommonUtils::resizeImage( $originalFile, $largeImage , 800, 620);
                                imagejpeg( imagecreatefromjpeg($largeImage) , $largeImage, 50);
                                $this->matched ++;
                                unlink($originalFile);
                            }
                            catch(Exception $e)
                            {
                                JLog::add($e->getCode() . ': ' .$e->getMessage(), JLog::WARNING, 'importer' );

                            }
                        }                           
                    }
                }
            }
            $photo->id = null;
            $photoTable->id = null;
        }
        unset($image);
    }
}
