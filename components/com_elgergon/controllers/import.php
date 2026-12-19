<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 jimport('joomla.log.log');
 /**
  * elgergon controller that saves dry asphaltic's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerImport extends JControllerBase{
     
      
    protected $dataFolder;
    protected $db = null;
    public function __construct()
    {

            parent::__construct();
            $this->dataFolder = JPATH_SITE . '/images/elgergon/uploaded/projects/'; 
            JLog::addLogger(array());          
    }

    public function execute() {
        $files = scandir($this->dataFolder);
        ini_set('memory_limit','256M');
        $db = JFactory::getDbo();
        $this->db = $db;
        JTable::addIncludePath(JPATH_ADMINISTRATOR . '/components/com_elgergon/models/tables/');
        foreach($files as $projectFolder) {
           
            if(is_dir($this->dataFolder . "/" . $projectFolder) && $projectFolder != "." && $projectFolder != "..") {
                if(file_exists($this->dataFolder . "/" . $projectFolder . "/finishedData.txt")) {
                    JLog::add('Importing from project folder' . $projectFolder, JLog::INFO, 'importer');
                    $string = file_get_contents($this->dataFolder . "/" . $projectFolder . "/data.dat");
                    $importData= json_decode($string);
                    $query = $db->getQuery(true);
                    $query->select('ps.id, ps.idProjectState, idProjectType, idProjectStepState')
                            ->from('#__elg_ergon_projects p ')
                            ->innerJoin('#__elg_ergon_projects_projectsstates ps  on p.id = ps.idProject and p.id = ' . $projectFolder . ' and  ps.idProjectStepState not in ( 4,5) and ps.idProjectStep = 2')
                            ->order('stateRecordedDate desc');
                    $db->setQuery($query);
                   
                    
                    $project = $db->loadObject();
                    $tableName = '';
                    $zipFile = JPATH_SITE . '/images/elgergon/imported/b' . $projectFolder . '_' . date('Ymd_His') . '.zip';
                    CommonUtils::zip(JPATH_SITE . '/images/elgergon/uploaded/projects/' . $projectFolder, $zipFile);
                    if($project != null)
                    {
                       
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
                            case 9:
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
                        if($tableName != '')
                        {
                            $data = new stdClass();
                            $data->$tableName = new stdClass();
                            $data->datafooter = new stdClass();
                            $data->hypsometries = new stdClass();
                            $data->projectsstates = new stdClass();
                            $data -> datathermalcommon = new stdClass();
                            $footerArray = array("appointmentDate", "appointmentDateTo", "idAppointmentType", "sendAddress", "sendFax", "sendMail", "stateComments");
                            $thermalCommon = [  "construction_year", "power_provider_id",  "gaz_provider_id", "heat_system_id", "cooling_system_id" ];
                            $statesArray = array("idNextStep",  "idProject");
                            $measurements = array();
                            foreach($importData as $item)
                            {
                                $key = $item->name;
                                $value = $item->value;
                                if(strpos($item->name, 'eq')!== false)
                                {
                                    $measurements[] = $item->name;
                                    $measurements[] = str_replace('eq', '', $item->name); 
                                }
    //                            
                                if(in_array($item->name, $measurements))
                                {
                                    $data->hypsometries->$key = $value;
                                }
                                elseif(in_array($key, $footerArray) )
                                {
                                    $data->datafooter->$key = $value;
                                }
                                elseif ( in_array( $key, $thermalCommon ) ) {
                                    $data -> datathermalcommon -> $key = $value;
                                }
                                elseif(in_array($key, $statesArray))
                                {
                                    $data->projectsstates->$key = $value;
                                }
                                else
                                {
                                    $data->$tableName->$key = $value;
                                }
                            }
                            unset($item);
                            $data->projectsstates->idProjectState = $idProjectState;
                            $data->projectsstates->id = $idProjectProjectState;
                            $data->projectsstates->idProjectStepState = $idProjectStepState;
                            $data->hypsometries->idProjectState = $idProjectProjectState;
                            $data->$tableName->idProjectState = $idProjectProjectState;

                            require_once JPATH_SITE . '/components/com_elgergon/models/' . strtolower($modelType) . '.php';
                            $modelClass ='ElgergonModel' . $modelType;
                            $model = new $modelClass();
                            $state = new JRegistry();
                            $state->set('formData', $data);
                            $state->set('idProjectState', $project->id);
                            $model->setState($state);
                            $this->storeImage($this->dataFolder  . $projectFolder, $thermalPhotoType, $idProjectProjectState, $projectFolder);
                          //  $this->deleteDir($this->dataFolder  . $projectFolder);
                          //  CommonUtils::deleteDirIfEmpty($this->dataFolder  . $projectFolder, ['finishedData.txt']);
                            $retval = 0;
                            system('rm -rf ' . escapeshellarg( $this -> dataFolder  . $projectFolder ), $retval);
                            
                        }
                        else
                        {
                             JLog::add('Table for project  ' . $project . ' not found  ',  JLog::WARNING, 'importer');
                        }
                    }
                    else
                    {
                         JLog::add('Project  ' . $project . ' not found in the database ',  JLog::WARNING, 'importer');                        
                    }
                }
                else
                {
                    JLog::add('No valid entry found for project ' . $projectFolder,  JLog::WARNING, 'importer');
                }
            }
           
        }
        unset($projectFolder);
        exit('ok');
    }
    
    
    public function storeImage($projectFolder, $thermalType, $idProjectProjectState, $idProject)
    {
        JLog::add('Start resizing images for project' . $idProject, JLog::INFO, 'importer');
        $storePlace = JPATH_SITE . '/images/elgergon';
        $photoTable = JTable::getInstance('photos','Table');
       
        $photo = new stdClass();
        $photo->idProjectState = $idProjectProjectState;
        
        $files = scandir($projectFolder);
        
        foreach($files as $imFolder) {
            $idPhotoType = 0;
            if($imFolder != '.' && $imFolder != '..')
            {
                if(is_dir($projectFolder  . '/' . $imFolder ))
                {      
                    if($imFolder == 'thermal')
                    {
                        if($thermalType != 0)
                        {
                            $idPhotoType = $thermalType;
                        } 
                        else
                        {
                            JLog::add("Thermal type 0 encountered ($projectFolder)", JLog::WARNING, 'importer');
                        }
                    }
                    else
                    {
                        $idPhotoType = str_replace('pt', '', $imFolder);
                    }   
                }
                elseif(strpos($imFolder,'signCus') !== false) 
                {
                    $idPhotoType = -1;
                }
                elseif(strpos($imFolder,'signTec') !== false)
                {
                    $idPhotoType = -2;
                }
            }                
          
            if($idPhotoType > 0)
            {
                
                
                $photo->idPhotoType = $idPhotoType;
                $images = scandir($projectFolder . '/' . $imFolder);
                if(count($images) > 0)
                {
                    $this->removeOldPhotos($idProjectProjectState, $idPhotoType, $photoTable, $projectFolder);                    
                }
                foreach($images as $image)
                {
                    if($image != '..' && $image != '.')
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
                                $originalFile =  $projectFolder . '/' . $imFolder . '/' . $image;
                                try
                                {
                                    CommonUtils::resizeImage($originalFile, $storePlace  . '/' . $id . '_thumb.' . $fileExt, 150, 100);
                                    //CommonUtils::resizeImage($originalFile, $storePlace  . '/' . $id .  '_med.' . $fileExt , 400, 300);
                                    $largeImage = $storePlace  . '/' . $id . '_large.' . $fileExt;
                                    CommonUtils::resizeImage( $originalFile, $largeImage, 800, 620);
                                    imagejpeg( imagecreatefromjpeg($largeImage) , $largeImage, 50);
                                    unlink($originalFile);
                                }
                                catch(Exception $e)
                                {
                                    JLog::add($e->getCode() . ': ' .$e->getMessage(), JLog::WARNING, 'importer' );
                                    
                                }
                            }                           
                        }                        
                    }
                    $photo->id = null;
                    $photoTable->id = null;
                }
                unset($image);
            }
            elseif($idPhotoType == -1)
            {
                $dot = strrpos($imFolder, '.') + 1;
                $fileExt = substr($imFolder, $dot);
                $origFile = $projectFolder . '/' . $imFolder;
                CommonUtils::resizeImage($origFile, $storePlace  . '/' . $idProject .  '_st.' . $fileExt , 400, 300);
                unlink($origFile);
            }
            elseif($idPhotoType == -2)
            {
                $dot = strrpos($imFolder, '.') + 1;
                $fileExt = substr($imFolder, $dot);
                $origFile = $projectFolder . '/' .  $imFolder;
                CommonUtils::resizeImage($origFile, $storePlace  . '/' . $idProject .  '_sc.' . $fileExt , 400, 300);
                unlink($origFile);
            }
       }
        unset($imFolder);
        
    }
    
   
  public static function deleteDir($dirPath) {
        if (! is_dir($dirPath)) {
            JLog::add("$dirPath must be a directory", JLog::ERROR, 'importer');
            throw new InvalidArgumentException("$dirPath must be a directory");
        }
        if (substr($dirPath, strlen($dirPath) - 1, 1) != '/') {
            $dirPath .= '/';
        }
        $files = glob($dirPath . '*', GLOB_MARK);
        foreach ($files as $file) {
            if (is_dir($file)) {
                self::deleteDir($file);
            } else {
                unlink($file);
            }
        }
        rmdir($dirPath);
    }
   
    
    
    private function removeOldPhotos($idProjectProjectState, $idPhotoType, $photoTable, $projectFolder)
    {
       
        $query = $this->db->getQuery(true);
        $this->db->setQuery($query);
        $query->select('id, photoExt')->from('#__elg_ergon_projectstates_photos')->where('idProjectState = ' . $idProjectProjectState . ' and idPhotoType = ' . $idPhotoType);
        $photos = $this->db->loadObjectList();
        
        foreach($photos as $photo)
        {
            $photoTable -> delete($photo -> id);
            if (file_exists(JPATH_SITE . '/images/elgergon/' . $photo -> id . '_thumb.' . $photo -> photoExt)):
                unlink(JPATH_SITE . '/images/elgergon/' . $photo -> id . '_thumb.' . $photo -> photoExt);
                //unlink(JPATH_SITE . '/images/elgergon/' . $photo -> id . '_med.' . $photo -> photoExt);
                unlink(JPATH_SITE . '/images/elgergon/' . $photo -> id . '_large.' . $photo -> photoExt);
            else:
                unlink(JPATH_SITE . '/images/elgergon/' . $projectFolder . '/' . $photo -> id . '_thumb.' . $photo -> photoExt);
               // unlink(JPATH_SITE . '/images/elgergon/' . $projectFolder . '/' . $photo -> id . '_med.' . $photo -> photoExt);
                unlink(JPATH_SITE . '/images/elgergon/' . $projectFolder . '/' . $photo -> id . '_large.' . $photo -> photoExt);
            endif;
        }
        unset($photo);
    }
}
