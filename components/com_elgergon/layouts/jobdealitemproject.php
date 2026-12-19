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

   
    <table class="table table-condensed">
        <tr>
            <td>
                <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_FULLNAME'); ?></p>
                <p><?php echo $this->data->set1->surname . ' ' . $this->data->set1->firstname?></p>
            </td>
            <td>
                <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROFESSION'); ?></p>
                <p><?php echo $this->data->set1->profession ?></p>
            </td>
            <td>
                <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_COMMUNICATION'); ?></p>
                <p><?php echo $this->data->set1->telephone .  ($this->data->set1->mobile != '' ? ', ' . $this->data->set1->mobile: '') . ' ' . ($this->data->set1->email != '' ? '<br />' . $this->data->set1->email: '')  ;?></p>
            </td>
        </tr>
        <?php if($this->data->set1->financialProgram != ''): ?>
        <tr>
            <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_FINANCIAL_PROGRAM') ?></p>
                    <p><?php echo $this->data->set1->financialProgram ?></p>
            </td> 
            <td>
                    <?php if($this->data->set1->idFinancialProgram > 0): ?>
                        <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_BANK') ?></p>
                        <p><?php echo $this->data->set1->bank ?></p>
                    <?php endif; ?>
            </td>
             <td>
                <?php if($this->data->set1->idFinancialProgram > 0): ?>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_BANK_CONTACT') ?></p>
                    <p><?php echo $this->data->set1->externalPartner ?></p>
                <?php endif; ?>
            </td>
        </tr>
        <?php else: ?>
        <tr>
             <td colspan="3">
                <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_FINANCIAL_PROGRAM') ?></p>
                <p><?php echo JText::_('COM_ELGERGON_WITHOUT_FINANCIAL_PROGRAM') ?></p>
             </td> 
        </tr>
        <?php endif; ?>
        <tr>
            <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_DATE') ?></p>
                    <p><?php echo $this->data->set1->stateDate ?></p>
            </td> 
            <td colspan="2">
                <p class="elg-label" ><br />
                <?php 
                if($this->data->set1->isNotSuccess == 1):
                    echo JText::_('COM_ELGERGON_IS_ΝΟΤ_SUCCESS');
                else:
                    echo JText::_('COM_ELGERGON_IS_SUCCESS');
                endif;
                ?>
               </p>                  
           </td> 
        </tr>
        <tr>
            <td colspan="3">
                <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS') ?></p>
                <p><?php echo nl2br($this->data->set1->stateComments) ?></p>
                <p>
                    <?php foreach ($this->data->set2 as $item):
                      echo ($item->comments != '' ? $item->comments .'<br />' : '');  
                    endforeach;
                    ?>
                </p>
            </td>
        </tr>
    </table>
 
   
   
