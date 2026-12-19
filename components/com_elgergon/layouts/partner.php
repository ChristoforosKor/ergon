<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Customer layout.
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
                <th>
                   <?php echo JText::_('COM_ELGERGON_FULLNAME') ?>
                </th>
                <td>
                    <p><?php echo $this->data->partner->externalPartner?></p>
                </td>
            </tr><tr>
                <th>
                    <?php echo JText::_('COM_ELGERGON_PARTNER_TYPE') ?>
                </th><td>
                    <?php echo $this->data->partner->partnerType ?>
                </td>
            </tr>
            <tr>
                <th>
                   <?php echo JText::_('COM_ELGERGON_TELEPHONE') ?>
                </th>
                <td>
                    <?php echo $this->data->partner->email ?>
                </td>
            </tr><tr>
                <th>
                    <?php echo JText::_('COM_ELGERGON_EMAIL') ?>
                </th>
                <td>
                    <?php echo $this->data->partner->email ?>
                </td>
               
            </tr>
            
        </tbody>
   </table>
   
</div>
