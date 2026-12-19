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
    <h2>
        <?php echo JText::_('COM_ELGERGON_PAYMENTS') ?>
    </h2>
    
    
     
      <?php 
        $implementationDates = 0;
        $paymentDates = 1;
        $showMaterial = 0;
        $showTelephone = 1;
        $showStepFilter = 1;
        $rc = 1;
        require __DIR__ . '/partfilters.php'; 
        ?>
      
        <table class="table condensed-list">
            <caption><?php echo JText::_('COM_ELGERGON_STATS_PAYMENTS_PER_PROJECTS');?></caption>
            <thead>
                <tr>
                    <th><?php echo JText::_('COM_ELG_AA'); ?></th>
                    <th><?php echo JText::_('COM_ELGERGON_CUSTOMER') ?></th>
                    <th><?php echo JText::_('COM_ELGERGON_PROJECT') ?></th>
                    <th><?php echo JText::_('COM_ELGERGON_PROPOSAL') ?></th>
                    <th class="right"><?php echo JText::_('COM_ELG_ERGON_PROJECT_VALUE') ?></th>
                    <th class="right"><?php echo JText::_('COM_ELGERGON_PROJECT_VAT_INSURANCE'); ?></th>
                    <?php /**
                    <th class="right"><?php echo JText::_('COM_ELGERGON_PROJECT_VALUE_VAT') ?></th>    
                    <th class="right"><?php echo JText::_('COM_ELGERGON_JOB_DEAL_INSURANCE_COST') ?></th>  
                    **/ ?>
                    <th class="right"><?php echo JText::_('COM_ELGERGON_TOTAL_VALUE') ?></th>
                     
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_PAYMENT_AMOUNT') ?></th>
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_PAYMENT_REST') ?></th>
                </tr>
           </thead>
            <tbody>
                <?php
                    $sa = 0;
                    $sc = 0;
                    //$svat = 0;
                    $svi = 0;
                    $data = $this->state->get('data')->set1; 
                    foreach($data as $item):  ?>
                <tr>
                    <td><?php echo $rc++ ;?></td>
                    <td><?php echo $item->surname . ' '  . $item->firstname ; ?></td>
                    <td><a href="<?php echo $this->commonUrl . '&view=proposalpaylist&idProjectState=' .  $item->idProjectState . '&idProject=' . $item->idProject . '&idStep=7' ?>" ><?php echo $item->projectType .  ' (' . $item->idProject .') ';  ?></a></td>
                    <td><?php echo $item->proposalTitle; ?></td>
                    
                   
                    <td  class="right"  ><?php  echo number_format($item->cost, 2, ",", "."); ?></td>
                    <td  class="right"  ><?php  echo number_format($item->costVat + $item->insuranceCost, 2, ",", "."); ?></td>
                   <?php /**
                    <td  class="right"  ><?php  echo number_format($item->costVat, 2, ",", "."); ?></td>
                    <td  class="right"  ><?php  echo number_format($item->insuranceCost, 2, ",", "."); ?></td>
                    **/ ?>
                    <td  class="right"  ><?php  echo number_format($item->cost + $item->costVat + $item->insuranceCost, 2, ",", "."); ?></td>
                     
                     
                    <td  class="right"  ><?php  echo number_format($item->amount, 2, ",", "."); ?></td>
                    <td  class="right"  ><?php  echo number_format(($item->cost + $item->costVat + $item->insuranceCost) - $item->amount, 2, ",", "."); ?></td>
                </tr>
                <?php 
                    $sa += $item->amount;
                    $sc += $item->cost;
                    //$svat += $item->costVat;
                    $svi += ($item->costVat + $item->insuranceCost);
                    endforeach;
                unset($item);?>
                <tr>
                    <td colspan="4" style="font-weight: bold;"><?php echo JText::_('COM_ELGERGON_SUM'); ?></td>
                    <td class="right" ><?php echo number_format($sc, 2, ",", ".") ?></td>
                    <?php /**
                    <td class="right" ><?php echo number_format($svat, 2, ",", ".") ?></td>
                    **/
                    ?>
                    <td class="right" ><?php echo number_format($svi, 2, ",", ".") ?></td>
                    <td class="right" ><?php echo number_format($sc + $svi, 2, ",", ".") ?></td>
                    <td class="right" ><?php echo number_format($sa, 2, ",", ".") ?></td>
                    <td class="right" ><?php echo number_format(($sc + $svi) - $sa, 2, ",", ".") ?></td>
                </tr>
            </tbody>
        </table>
        
    
</div>
