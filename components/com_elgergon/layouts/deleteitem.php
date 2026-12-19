<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Delete item wqrapper layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>

    <div class="elg-column c3">
        <?php 
          
            echo '<strong>', $this->deleteMessage, '<br />', JText::_('COM_ELGERGON_PROCEDURE_IS_NOT_REVERSABLE'), '</strong><br />';
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/deletebuttons.php';
            echo '<div class="clerafix">&nbsp;</div>';
            require JPATH_COMPONENT_SITE . '/layouts/' . $this->basicData['delPrev'] . '.php';
            echo '<div class="clerafix">&nbsp;</div>';
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/deletebuttons.php';
        ?>
   </div>


