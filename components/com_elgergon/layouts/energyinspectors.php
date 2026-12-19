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
	<h3>Modal header</h3>
</div>
<div class="modal-body">
	<table class="table table-striped table-condensed">
            <thead>
                <tr>
                    <th></th>
                    <th><?php echo JText::_('COM_ELG_ID') ?></th>
                    <th><?php echo JText::_('COM_ELGERGON_ENERGYINSPECTOR_SHORT')  ?></th>
                    <th><?php echo JText::_('COM_ELGERGON_ADDRESS') ?></th>
                    <th><?php echo JText::_('COM_ELGERGON_COMMUNICATION') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($this->data as $item): ?>
                <tr>
                    <th><input type="radio" name="eiSelected" /></th>
                    <th><?php echo $item->id; ?></th>
                    <th><?php echo $item->inspectorName;  ?></th>
                    <th><?php echo $item->inspectorAddress; ?></th>
                    <th><?php echo $item->inspectorPhone; ?></th>
                </tr>
                <?php 
                    endforeach; 
                    unset($item);
                    ?>
            </tbody>
        </table>
</div>
<div class="modal-footer">
	<button type="button" data-dismiss="modal" class="btn">Close</button>
	<button type="button" class="btn btn-primary">Ok</button>
</div>
