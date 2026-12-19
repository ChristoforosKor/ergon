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
            <div class="elg-label" ><?php echo JText::_('COM_ELGERGON_FULLNAME') ?>: </div>
            <div><?php echo $this->data->fullname ?></div>
       </div>
        <?php /**
       <div class="elg-form">
            <div class="elg-label" ><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_PERSONNEL_SPECIALITY') ?></div>
            <div><?php echo $this->data->personnelspeciality ?></div>
       </div>
         * **/ ?>
         
       <div class="elg-form">
            <div class="elg-label" ><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_ROLE') ?></div>
            <div><?php echo $this->data->projectRole ?></div>
       </div>
    </div>

