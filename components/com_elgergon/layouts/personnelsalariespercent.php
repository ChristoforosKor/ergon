<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Personnel payments layout.
  * @package e-logism.joomla.ergon;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */


 ?>


<div class="elg">
    <h2>
        <?php echo JText::_('COM_ELGERGON_PAYMENTS') ?>
    </h2>
    <?php require JPATH_COMPONENT_SITE . '/layouts/personnelsalariesfilterspercent.php'; ?>
    <div class="clearfix">&nbsp</div>
   
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th rowspan="2" >Συνεργάτης</th>
                <th rowspan="2" >Έργον</th>
                <th colspan="5">Αιτιολογία</th>
                <th rowspan="2">Αμοιβή</th>
                <th rowspan="2">Υπόλοιπο</th>
            </tr>
            <tr>
                <th>Ημερομηνία</th>
                <th>Κίνηση</th>
                <th>Ποσό</th>
                <th>Έξοδα</th>
                <th>Ποσοστό (%)</th>
                
            </tr>
    </thead>
           <tbody>
          <?php 
            if(count($this -> data)>0): 
                $sAmount =0;
                $sSalary = 0;
                $sFee = 0;
                foreach($this -> data as $item): 
                   
          ?>
            <tr>
               
                <td><?php echo $item['name']; ?></td>
                
                <td class="right" ><?php echo $item['id']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($item['payment_date'])); ?></td>
                <td><?php echo $item['paymentType']; ?></td>
                <td class="right" ><?php echo number_format($item['amount'], 2, ",", "."); ?></td>
                <td class="right" ><?php echo number_format($item['fee'], 2, ",", "."); ?></td>
                <td class="right"><?php echo number_format($item['percentSalary'], 2, ",", ".");?>%</td>
                <td class="right" ><?php echo number_format($item['salary'], 2, ",", "."); ?></td>
                <td class="right" ><?php echo number_format($item['amount'] - $item['salary'], 2, ",", "."); ?></td>
            </tr>
            <?php 
                    $sAmount += $item['amount'];
                    $sSalary += $item['salary'];
                    $sFee += $item['fee'];
                endforeach; 
                unset($item);
            ?>
            
           <tr>
                <td class="right"  colspan="4"><strong><?php echo JText::_('COM_ELGERGON_TOTAL_SUM'); ?></strong></td>
                <td class="right" ><strong><?php echo number_format($sAmount, 2, ",", "."); ?></strong></td>
                <td class="right" ><strong><?php echo number_format($sFee, 2, ",", "."); ?></strong></td>
                <td></td>
                <td class="right" ><strong><?php echo number_format($sSalary, 2, ",", "."); ?></strong></td>
                <td class="right" ><strong><?php echo number_format($sAmount - $sSalary, 2, ",", "."); ?></strong></td>
            </tr>
        <?php else: ?>
        <tr>
            <td colspan="9"><?php echo JText::_('COM_ELG_NO_RECORDS'); ?></td>
        </tr>
        <?php endif; ?>
        </tbody>
    </table>    
</div>