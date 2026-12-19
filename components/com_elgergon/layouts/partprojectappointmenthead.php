<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * apponntmet header layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<p class="elg-label" style="font-size: large">
        <?php echo JText::_('COM_ELGERGON_ID_PROJECTSTATE') ?>: <?php echo CommonUtils::getNumWithZeros($this->basicData['idProjectState']) ?>
</p>