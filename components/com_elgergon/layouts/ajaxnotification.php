<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Phone layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>

<div class="modal-header">
	<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
	<h3><?php echo JText::_('COM_ELG_ERGON_MESSAGE'); ?></h3>
</div>
<div class="modal-body  modal-lg" style="text-align: left">
    <?php echo $this->data->messageBody; ?>
   
</div>
<div class="modal-footer">
   
</div>
