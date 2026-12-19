<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE .  '/libraries/tbs/tbs_class.php'; 
 /**
  * History layout layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
 
    require 'partprojecthead.php';
 
  $tbs = new clsTinyButStrong;
  $tbs->LoadTemplate(JPATH_COMPONENT_SITE . '/layouts/history.html', false);
        
        $tbs->MergeBlock('c', $this->data->comments);
        $tbs->Show(TBS_OUTPUT);
?>

   


