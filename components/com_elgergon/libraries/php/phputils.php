<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Class that holds common php utils.
  * @package e-logism.libraries.php;
  * @author Christoforos J. Korifidis
  * 
  */


class PHPUtils {
   
    public static function downloadFile($dir, $fileName, $application = 'application/octet-stream' )
    {
        ignore_user_abort(true);
        $path = "$dir/$fileName";
        $tf = '';
        if(file_exists($path . '.zip'))
        {
            
            $u = uniqid();
            $tf = $path . '_' . $u;
            self::unzipFile($path . '.zip', $tf);
            $path = $tf . '/' . basename($fileName);
        }
        else {
           
            if(!file_exists($path))
            {
                return '';
            }
        }
        
        //$file= "$dir/$fileName";
        header('Content-Description: File Transfer');
        header("Content-type: $application");
        header("Content-Transfer-Encoding: Binary");
        header("Content-length: ".filesize($path));
        header("Content-disposition: attachment; filename=\"".basename($fileName)."\"");
        readfile("$path");
        if ($tf !='')
        {
            self::deleteDir($tf);
        }
    }
    
    public static function unzipFile($archivePath, $extractToPath)
    {
        $zip = new ZipArchive;
        $res = $zip->open($archivePath);
        if ($res === true) {
          $zip->extractTo($extractToPath);
          $zip->close();
          return true;
        } else {
          return false;
        }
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
    
    public static function getImage($src) 
    {
        $info = getimagesize($src);
        if ($info['mime'] == 'image/jpeg'): 
            $image = imagecreatefromjpeg($src);
        elseif ($info['mime'] == 'image/gif'): 
            $image = imagecreatefromgif($src);
        elseif ($info['mime'] == 'image/png'):        
            $image = imagecreatefrompng($src);
        else:
            throw Exception("Uknown image format for $src");
        endif;
        return $image;
    }
}