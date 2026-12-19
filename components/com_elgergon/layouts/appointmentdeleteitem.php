<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Proposal layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<div class="elg">
     <?php require JPATH_COMPONENT_SITE . '/layouts/partprojecthead.php' ; ?>
    <table class="info" >
        <?php require JPATH_COMPONENT_SITE . '/layouts/appointmentitem.php'; ?>
   </table>
</div>
