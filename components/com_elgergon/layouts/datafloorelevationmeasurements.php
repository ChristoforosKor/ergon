<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Stamped Floor layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<div class="elg">
   <?php 
   require JPATH_COMPONENT_SITE . '/layouts/partprojecthead.php'; 
   $htmlIndex = 0;
    
    require_once JPATH_SITE . '/components/com_elgergon/layouts/measurementsfloorelevation.php';
    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php';
?>
</div>
