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
<div class="clearfix">&nbsp;</div>
    <div class="elg">
       <div class="elg-form">
            <div class="elg-label" ><?php echo JText::_('COM_ELGERGON_MATERIAL') ?>: </div>
            <div><?php echo $this->data->material ?></div>
       </div>
       <div class="elg-form">
            <div class="elg-label" ><?php echo JText::_('COM_ELGERGON_UNIT') ?></div>
            <div><?php echo $this->data->materialunit ?></div>
       </div>
       <div class="elg-form">
            <div class="elg-label" ><?php echo JText::_('COM_ELGERGON_UNIT_PRICE') ?></div>
            <div><?php echo $this->data->unitPrice ?></div>
       </div>
       <div class="elg-form">
            <div class="elg-label" ><?php echo JText::_('COM_ELGERGON_QUANTITY') ?></div>
            <div><?php echo $this->data->quantity ?></div>
      </div>
    </div>

