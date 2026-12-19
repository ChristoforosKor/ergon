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
	<h3><?php echo JText::_('COM_ELGERGON_SELECT_ENERGY_INSPECTOR') ?></h3>
</div>
<div class="modal-body">
	<table id="inspectorTab" class="table">
            <thead>
                <tr>
                    
                    <th><?php echo JText::_('COM_ELG_ID') ?></th>
                    <th><?php echo JText::_('COM_ELGERGON_ENERGYINSPECTOR_SHORT')  ?></th>
                    <th><?php echo JText::_('COM_ELGERGON_ADDRESS') ?></th>
                    <th><?php echo JText::_('COM_ELGERGON_COMMUNICATION') ?></th>
                </tr>
            </thead>
            <tbody class="energy-inspector-data">
                <?php foreach($this->data as $item): ?>
                <tr>
                    <td><div><input type="radio" name="eiSelected" value="<?php echo $item->id; ?>"/>&nbsp;<span><?php echo $item->idRegistry; ?></span></div></td>
                    <td><?php echo $item->inspectorName;  ?></td>
                    <td><?php echo $item->inspectorAddress; ?></td>
                    <td><?php echo $item->inspectorPhone; ?></td>
                </tr>
                <?php 
                    endforeach; 
                    unset($item);
                    ?>
            </tbody>
        </table>
    <div class="form" style="display:none" id="formHolder">
        <form id="ajaxInpsectorForm">
            
            <?php 
                echo $this->form->getInput('id') ; 
                echo JHTML::_( 'form.token' );
            ?>
            <div class="formelm">
                <?php echo $this->form->getLabel('idRegistry') . $this->form->getInput('idRegistry') ; ?>
            </div>
            <div class="formelm">
                <?php echo $this->form->getLabel('inspectorName') . $this->form->getInput('inspectorName') ; ?>
            </div>
            <div class="formelm">
                <?php echo $this->form->getLabel('inspectorAddress') . $this->form->getInput('inspectorAddress') ; ?>
            </div>
            <div class="formelm">
                <?php echo $this->form->getLabel('inspectorPhone') . $this->form->getInput('inspectorPhone') ; ?>
            </div>
            <div class="formelm">
                <?php echo $this->form->getLabel('inspectorEmail') . $this->form->getInput('inspectorEmail') ; ?>
            </div>
            <div class="formelm">
                <?php echo $this->form->getLabel('inspectorBuildings') . $this->form->getInput('inspectorBuildings') ; ?>
            </div>
            <div class="formelm">
                <?php echo $this->form->getLabel('inspectorBoiler') . $this->form->getInput('inspectorBoiler') ; ?>
            </div>
            <div class="formelm">
                <?php echo $this->form->getLabel('inspectorClima') . $this->form->getInput('inspectorClima') ; ?>
            </div>
            <div class="formelm">
                <?php echo $this->form->getLabel('isBasedHere') . $this->form->getInput('isBasedHere') ; ?>
            </div>
            <div class="formelm">
                <?php echo $this->form->getLabel('idCounty') . $this->form->getInput('idCounty') ; ?>
            </div>
        </form>
    </div>
</div>
<div class="modal-footer">
    <div id="ajaxEnergySelect">
        <button type="button" data-dismiss="modal" class="btn"><?php echo JText::_('COM_ELG_CLOSE') ?></button>
        <button type="button" data-dismiss="modal" class="btn" onclick="noEnergyInspector()"><?php echo JText::_('COM_ELG_NO_INPECTOR') ?></button>
        <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="setEnergyInspector()"><?php echo JText::_('COM_ELGERGON_SELECT_ENERGY_INSPECTOR') ?></button>
        <button type="button" class="btn btn-primary"  onclick="addNewEnergyInspector()"><?php echo JText::_('COM_ELG_ADD') ?></button>
    </div>
    <div id="ajaxEnergyAdd" style="display:none">
        <button type="button" class="btn"  onclick="returnToEnergyInspectorList()"><?php echo JText::_('COM_ELG_RETURN') ?></button>
        <button type="button" class="btn btn-primary"  onclick="saveEnergyInspector()"><?php echo JText::_('COM_ELG_SUBMIT') ?></button>
    </div>
</div>
