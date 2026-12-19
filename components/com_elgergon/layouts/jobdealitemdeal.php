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
       <tr>
            <th><?php echo JText::_('COM_ELGERGON_KEFALAIO_KODIKOS') ?></th><td colspan="4"><?php echo $this->data->set1->kefkod ?></td>
        </tr>
        <tr>
            <td>
                <p class="elg-label" ><?php echo JText::_('COM_ELG_ERGON_FINAL_VALUE') ?></p>
                <p>
                    <?php echo number_format($this->data->set1->cost, 2, ",", "."); ?><br />
                    <span class="elg-label"><small><?php echo JText::_('COM_ELG_ERGON_PERCENT_DISCOUNT') ?>:</small></span><span><?php echo number_format($this -> data -> set1 -> discount, 2, ',' ,'.'); ?> %</span> 
                </p>
            </td> 
            <td>
                <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROJECT_VALUE_VAT') ?></p>
                <p><?php echo number_format($this->data->set1->costvat, 2, ",", "."); ?></p>
            </td>
            <td>
                <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_JOB_DEAL_INSURANCE_COST') ?></p>
                <p><?php echo number_format($this -> data -> set1 -> insuranceCost, 2, ",", "."); ?></p>
            </td>
            <td>
                <p  class="elg-label"><?php echo JText::_('COM_ELG_ERGON_EXTRA_FEES'); ?></p>
                <p><?php echo number_format($this -> data -> set1 -> extraFee, 2, ",", "."); ?><br /><span class="elg-label"><?php echo JText::_('COM_ELG_ERGON_EXTRA_FEE_SPLITABLE'), '</span>: <span>', CommonUtils::getYesNo($this -> data -> set1 -> isExtraFeeSplitable) ?></span></p>
                
               
            </td> 
            <td>
                <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_SUM') ?></p>
                <p><?php echo number_format(($this -> data -> set1 -> costvat + $this -> data -> set1 -> cost + $this -> data -> set1 -> insuranceCost + $this -> data -> set1 -> extraFee) , 2, ",", "."); ?></p>
            </td>
        </tr>
        <tr>
            <td>
                <p class="elg-label"><?php echo JText::_('COM_ELGERGON_COMMISSION') ?>: </p>
                 <em><?php echo $this -> data -> set1 -> commission;?></em>
            </td>
            <td colspan="4">
                <p class="elg-label" ><?php echo JText::_('COM_ELG_ERGON_PERCENT_SALESMAN') ?>: </p>
                 <em><?php echo $this -> data -> set1 -> percentSalary;?>%</em>
            </td>
        </tr>
