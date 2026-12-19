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
<div class="elg">
    
   
   
    <table class="table">
        <?php  $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php'  ?>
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
        <tr>
            <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_DATE') ?></p>
                    <p><?php echo $this->data->set1->stateDate ?></p>
            </td> 
            <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_COMPETITOR') ?></p>
                    <p><?php echo $this->data->set1->competitor ?></p>
            </td> 
            <td>
                <p class="elg-label" >
                    <?php  echo JText::_('COM_ELGERGON_IS_ΝΟΤ_SUCCESS'); ?>
               </p>                  
           </td> 
        </tr>
        <tr>
            <td colspan="3">
                <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS') ?></p>
                <p><?php echo $this->data->set1->stateComments ?></p>
            </td>
        </tr>
    </table>
</div>
