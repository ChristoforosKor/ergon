<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
   //require JPATH_SITE .'/components/com_elgergon/controllers/datatechnicianeditsave.php';
// require_once JPATH_SITE . '/components/com_elgergon/libraries/zipfile/class.recursivezip.php';
 jimport('joomla.log.log');
 /**
  * elgergon controller that saves dry asphaltic's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerImportThermalPhotos extends JControllerBase{
     
      
    protected $dataFolder;
    protected $db = null;
    public function __construct()
    {

            parent::__construct();
            $this->dataFolder = JPATH_SITE . '/images/elgergon/uploaded/thermalphotos/'; 
            JLog::addLogger(array());          
    }

    public function execute() {
       
        date_default_timezone_set('Europe/Athens');
        $files = scandir($this->dataFolder);
        ini_set('memory_limit','256M');
        set_time_limit(-1);
        $db = JFactory::getDbo();
        $this->db = $db;
        JTable::addIncludePath(JPATH_ADMINISTRATOR . '/components/com_elgergon/models/tables/');
       
        foreach($files as $projectFolder):
          
            if(is_dir($this->dataFolder . "/" . $projectFolder) && $projectFolder != "." && $projectFolder != ".."):  
                  
                $query = $db->getQuery(true);
                $query->select('ps.id, ps.idProjectState, idProjectType, idProjectStepState')
                            ->from('#__elg_ergon_projects p ')
                            ->innerJoin('#__elg_ergon_projects_projectsstates ps  on p.id = ps.idProject and p.id = ' . $projectFolder . ' and ps.idProjectStep =2 and idProjectStepState not in (4,5)')
                            ->order('stateRecordedDate desc');
                $db->setQuery($query);
                $project = $db->loadObject();
                $zipFile = JPATH_SITE . '/images/elgergon/imported/ptherm' . $projectFolder . '_' . date('Ymd_His') . '.zip';
                CommonUtils::zip($this->dataFolder . $projectFolder, $zipFile);      
                if($project != null):
                   
                        $idProjectType = $project->idProjectType;
                        $idProjectProjectState = $project->id;
                        $idProjectState = $project->idProjectState;
                        $idProjectStepState = $project->idProjectStepState;

                        switch($idProjectType) {
                            case 1: 
                                $modelType = 'DataThermalDomaEditSave';
                                $tableName = 'datathermaldoma';
                                $thermalPhotoType = 2;
                                break;
                            case 2: 
                                $modelType = 'DataThermalFaceEditSave';
                                $tableName = 'datathermalfaces';
                                $thermalPhotoType = 79;
                                break;
                            case 4: 
                                $modelType = 'DataDryBasementEditSave';
                                $tableName = 'datadrybasement';
                                $thermalPhotoType = 0;
                                break;
                            case 5: 
                                $modelType = 'DataGutterEditSave';
                                $tableName = 'datagutters';
                                break;
                            case 6:  
                                $modelType = 'DataDryAsphalticEditSave';
                                $tableName = 'datadryasphaltic';
                                $thermalPhotoType = 33;
                                break;
                            case 7: 
                                $modelType = 'DataFloorElevationEditSave';
                                $tableName = 'datafloorelevation';
                                $thermalPhotoType = 0;
                                break;
                            case 8 : 
                                $modelType = 'DataStampedEditSave';
                                $tableName = 'datastamped';
                                 $thermalPhotoType = 0;
                                break;
                            case 15: 
                                $modelType = 'datavatodomaEditSave';
                                $tableName = 'datavatodoma';
                                $thermalPhotoType = 0;
                                break;
                        }
                        $data = new stdClass();
                        if(isset($tableName)):
                            $data->$tableName = new stdClass();
                            $data->$tableName->idProjectState = $idProjectProjectState;
                            $this -> storeProjectImages($this->dataFolder  . $projectFolder, $thermalPhotoType, $idProjectProjectState, $projectFolder);
                            CommonUtils::deleteDirIfEmpty( $this -> dataFolder  . $projectFolder );           
                            //$this -> emptyDir($this->dataFolder  . $projectFolder);
                          
                        endif;
                    else: //project
                         JLog::add('Project  ' . $project . ' not found in the database ',  JLog::WARNING, 'thermalimporter');
                    endif;// project
          
            endif; //if project folder
          
        endforeach; 
        unset($projectFolder);
       
    }
    
    
    public function storeProjectImages($projectFolder, $idPhotoType, $idProjectProjectState, $idProject)
    {
        
        JLog::add(' Start resizing images for project ' . $idProject, JLog::INFO, 'ThremalImporter');
        $storePlace = JPATH_SITE . '/images/elgergon';
        $photoTable = JTable::getInstance('photos','Table');
       
        $photo = new stdClass();
        $photo->idProjectState = $idProjectProjectState;
        
            $photo->idPhotoType = $idPhotoType;
            $images = scandir($projectFolder);
            foreach($images as $image)
            {
                if($image != '..' && $image != '.' && !is_dir($projectFolder . '/' . $image))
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
                                        JLog::add($err, JLog::WARNING, 'thermalimporter' );
                                    }
                                    unset($error);
                            }
                            else 
                            {
                                    $id= $photoTable->id;
                                    $originalFile =  $projectFolder . '/' . $image;
                                    JLog::Add($originalFile, JLog::INFO);
                                    try
                                    {
                                            CommonUtils::resizeImage($originalFile, $storePlace  . '/' . $id . '_thumb.' . $fileExt, 150, 100);
                                           // CommonUtils::resizeImage($originalFile, $storePlace  . '/' . $id .  '_med.' . $fileExt , 400, 300);
                                            $largeImage = $storePlace  . '/' . $id . '_large.' . $fileExt;
                                            CommonUtils::resizeImage( $originalFile, $largeImage , 800, 620);
                                            imagejpeg( imagecreatefromjpeg($largeImage) , $largeImage, 50);
                                            unlink($originalFile);
                                    }
                                    catch(Exception $e)
                                    {
                                            JLog::add($originalFile . ', ' . $storePlace  . '/' . $id . '_large.' . $fileExt . '. ' . $e->getCode() . ': ' .$e->getMessage(), JLog::WARNING, 'thermalimporter' );

                                    }
                                   
                                    
                            }                           
                    }                        
                }
                $photo->id = null;
                $photoTable->id = null;
            }
            unset($image);      
        }
        /**
	public static function emptyDir($dirPath) {
            if (! is_dir($dirPath)) {
                JLog::add("$dirPath must be a directory", JLog::ERROR, 'importer');
            }
            JLog::Add("Emptying directory $dirPath", JLog::INFO);
            $files = scandir($dirPath);
            JLog::Add(json_encode($files));
            if( $files === false):
                throw new InvalidException("$dirPath could not be opened during evacuation");
            else:
                foreach ($files as $file):
                    if (!is_dir("$dirPath/$file")):
                        unlink("$dirPath/$file");
                    endif;
                endforeach;
                unset($file);
                rmdir($dirPath);
            endif;
            
        }
         * 
         */
}