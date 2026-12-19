<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 jimport('joomla.filesystem.file');
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollerview.php';
 require JPATH_COMPONENT_SITE .'/models/datautils.php';
 
 /**
  * elgergon controller that saves mulitple uploaded .
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerMultipleFilesSave extends JControllerBase{
    
    public function execute()
    {
        
        $input = $this->getInput();
        $uploadedFiles = $input->files->get('url',null, 'ARRAY');
       // var_dump($uploadedFiles);
        if (!is_array($uploadedFiles)):        
            exit('not array');
        endif;
        $idProjectState = $input -> get('idProjectState', 0, 'INT');
        if($idProjectState > 0 ):
            $db = JFactory::getDbo();
            $idProject = DataUtils::getProjectByStateStep($db, $idProjectState)['idProject'];
            $storePlace = JPATH_ROOT . '/images/elgergon/' . $idProject;
            $idPhotoType = $input -> get('phototype', 0, 'INT');            
            if($input -> getInt('sf', 0) == 1 ):
                $this ->deleteOld( $db, $idProjectState, $idPhotoType);
            endif;
            $photoTable = JTable::getInstance('photos','Table');
            $photo = new stdClass();            
            $photo -> idProjectState = $idProjectState;
            $photo -> idPhotoType = $idPhotoType;
            $photo -> photoFolder = $idProject;
            foreach($uploadedFiles as $file):                
                $fileExt = strtolower(JFile::getExt($file['name']));                   
                if($fileExt != ''):
                    $photo -> photoExt = $fileExt;
                    $photoTable -> bind($photo);
                    $res = $photoTable -> store();
                    if(!$res):
                         $errors =  $photoTable -> getErrors();
                         $err = '';
                         foreach($errors as $error)
                         {
                             $err .= $error -> getMessage();
                         }
                         unset($error);
                         echo($err);
                         exit();
                    else: 
                        $id= $photoTable -> id;
                        $originalFile =  $storePlace  . '/' . $id ;
                        JFile::upload($file['tmp_name'], $originalFile . '.' . $fileExt);   
                    
                         CommonUtils::resizeImage($originalFile . '.' .$fileExt, $originalFile . '_thumb.' . $fileExt, 150, 100);
                        // CommonUtils::resizeImage($originalFile . '.' . $fileExt, $originalFile . '_med.' . $fileExt , 400, 300);
                        $largeImage = $originalFile . '_large.' . $fileExt;
                        CommonUtils::resizeImage( $originalFile . '.' . $fileExt, $largeImage, 800, 620);
                        imagejpeg(Utils::getImage($largeImage), $largeImage, 40);
                    endif;
                    $photo->id = null;
                    $photoTable->id = null;
                endif;
            endforeach;
            unset($file);
            exit();
        endif;
    }
    
    private function deleteOld($db, $project_state_id, $photo_type_id)
    {
        $query = $db -> getQuery(true);
        $query -> clear();
        $query -> delete( $db -> quoteName('#__elg_ergon_projectstates_photos') ) -> where( 'idProjectState = ' . $db -> quote( $project_state_id ) . ' and idPhotoType = '  . $db -> quote( $photo_type_id ) );
        $db ->setQuery( $query) -> execute();
        $query -> clear();
    }
    public function redirect(){}
} 
