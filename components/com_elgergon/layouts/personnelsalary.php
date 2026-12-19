<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Personel salary layout.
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
                   <?php echo JText::_('COM_ELGERGON_PAYMENT_DATE') ?>
                </th>
                <td>
                    <?php echo $this->data->personnelSalary->paymentDate?>
                </td>
            </tr><tr>
                <th>
                    <?php echo JText::_('COM_ELGERGON_PARTNER') ?>
                </th><td>
                    <?php echo $this->data->personnelSalary->externalPartner?>
                </td>
            </tr>
            <tr>
                <th>
                   <?php echo JText::_('COM_ELGERGON_project') ?>
                </th>
                <td>
                   <?php echo $this->data->personnelSalary->projectType?> (<?php echo $this->data->personnelSalary->idProject?>)
                </td>
            </tr><tr>
                <th>
                    <?php echo JText::_('COM_ELGERGON_DAY_PAY') ?>
                </th>
                <td>
                   <?php echo $this->data->personnelSalary->dayCost?>
                </td>
               
            </tr>
            <tr>
                <th>
                    <?php echo JText::_('COM_ELGERGON_DAY_OVERDUE') ?>
                </th>
                <td>
                   <?php echo $this->data->personnelSalary->overPay?>
                </td>
               
            </tr>
             <tr>
                <th>
                    <?php echo JText::_('COM_ELGERGON_SUM') ?>
                </th>
                <td>
                   <?php echo $this->data->personnelSalary->amount?>
                </td>
               
            </tr>
        </tbody>
   </table>
   
</div>