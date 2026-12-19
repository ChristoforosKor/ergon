<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Proposal layout.
  * @package e-logism.joomla.ergon.site;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<div class="elg">
    <?php require 'partprojecthead.php' ?>
    <?php echo '<h3>' . JText::_('COM_ELGERGON_ENERGY_DATA_SHET_OF_OFFER') . '</h3>' ; ?>
    <table class="info" >
        <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
          
            require 'sheetitem.php'; ?>
   </table>
</div>
