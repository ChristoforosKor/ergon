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
    <table class="info" >
        <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php'
        ?>     
        <tbody class="no-zebra" >
            <tr>
                <?php /**
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CUSTOMER_USER_APPLY') ?></p>
                    <p><?php echo $this->set1->name ?></p>
                </td>
                 * 
                 */?>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CALL_NUMBER') ?></p>
                    <p><?php echo $this->set1->callNumber ?></p>
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CALL_DATE') ?></p>
                    <p><?php echo JHTML::_('date', $this->set1->callDate , 'Y /m /d H:i:s') ?></p>
                </td>
               
                
           
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CALL_DURATION') ?></p>
                    <p><?php echo $this->set1->callDuration ?></p>
                </td>
            </tr>
            <tr>
                 <td coslpan="2">
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS') ?></p>
                    <p><?php echo $this->set1->comments ?></p>
                </td>
            </tr>
        </tbody>
   </table>
</div>
