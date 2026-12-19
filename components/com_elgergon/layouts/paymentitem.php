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
<?php /**
<tr>
            
                <th>
                        <?php echo JText::_('COM_ELGERGON_PROJECT_VALUE') ?>
                </th>
                <td>
                        <?php echo $this->data->set1->cost ?>
                </td>
            
        </tr>
         <tr>
            
                <th>
                        <?php echo JText::_('COM_ELGERGON_PROJECT_VALUE_VAT') ?>
                </th>
                <td>
                        <?php echo $this->data->set1->costvat ?>
                </td>
            
        </tr>
        <tr>
            <td coslapn="2">
                ---
            </td>
        </tr>
 * 
 */
?>
 <tr>
            
                <th>
                        <?php echo JText::_('COM_ELGERGON_PAYMENT_DATE') ?>
                </th>
                <td>
                        <?php echo CommonUtils::getDateFormated($this->data->set2->paymentDate) ?>
                </td>
            
        </tr>
        <tr>
            
                <th>
                        <?php echo JText::_('COM_ELGERGON_PAYMENT_TYPE') ?>
                </th>
                <td>
                        <?php echo $this->data->set2->paymentType ?>
                </td>
            
        </tr>
       
        
       
         <tr>
            
                <th>
                        <?php echo JText::_('COM_ELGERGON_PAYMENT_OPTION') ?>
                </th>
                <td>
                        <?php echo $this->data->set2->paymentOption ?>
                </td>
            
        </tr>
            <?php switch($this->data->set2->idPaymentOption): 
                case 2 : ?>
        <tr>
            
                    <th>
                            <?php echo JText::_('COM_ELGERGON_PAYMENT_BANK_ACCOUNTS') ?>
                    </th>
                    <td>
                            <?php echo $this->data->set2->paymentAttribute ?>
                    </td>
            
        </tr>
                <?php
                    break;
                    case 3:  ?>
        <tr>
                
                    <th>
                            <?php echo JText::_('COM_ELGERGON_PAYMENT_CHECK_EXPIRE_DATE') ?>
                    </th>
                    <td>
                            <?php echo CommonUtils::getDateFormated($this->data->set2->expireDate) ?>
                    </td>
                
        </tr>
            <?php endswitch;?>
        <tr>
                
                    <th>
                            <?php echo JText::_('COM_ELGERGON_PAYMENT_AMOUNT') ?>
                    </th>
                    <td>
                            <?php echo number_format($this->data->set2->amount,2, ",", ".") ?>
                    </td>
                
        </tr>
        <?php if($this->data->set2->comments != ''): ?>
            <tr>

                <th colspan="2" style="text-align:left" >
                        <?php echo JText::_('COM_ELGERGON_COMMENTS') ?>
                </th>
            </tr>
            <tr>
                <td colspan="2">
                        <?php echo nl2br($this->data->set2->comments); ?>
                </td>

            </tr>
        <?php endif; ?>
