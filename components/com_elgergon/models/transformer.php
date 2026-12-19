<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
   
    
 /**
  * Appointment save model.
  * @package e-logism.ergon.site.
  * @subpackage models.
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class Transformer extends JModelDatabase
 { 
     public static function transform(JTable $data, $action)
     {
         
         
         $filePath = JPATH_COMPONENT_SITE . '/models/transform' . $action . '.php';
         if(file_exists($filePath))
         {
             require_once $filePath;
             $transformClass = "Transform$action";
             $transformInstance = new $transformClass();
             $transformInstance->transform($data);
             return true;
         }
         else
         {
             return false;
         }
     }
 }
?>