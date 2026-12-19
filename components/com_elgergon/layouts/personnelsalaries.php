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
    <?php require JPATH_COMPONENT_SITE . '/layouts/personnelsalariesfilters.php'; ?>
    <div class="clearfix">&nbsp</div>
   
    <table class="table">
            
            <thead>
                <tr>
                    <th><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_WEEK') ?></th>
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_DAYS_PAY'); ?></th>
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_DAY_OVERDUE') ?></th>   
					<th class="right" ><?php echo JText::_('COM_ELGERGON_JOB_DEAL_INSURANCE_COST'); ?></th>					
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_SUM') ?></th> 
                   
                </tr>
           </thead>
           <tbody>
          <?php 
            if(count($this->data)>0): 
                $data = $this->data;
                $sDay =0;
                $sOver = 0;
				$sInsurance = 0;
                $sTotal = 0;
                foreach($data as $item): 
                   
          ?>
            <tr>
               
                <td><a href="<?php echo $this->commonUrl , '&view=salarytable&controller=salarytable&weekstart=' . $item->weekstart .'&impyear=' . $item->implementationYear; ?>" ><?php echo $item->implementationWeek; ?> (<?php echo CommonUtils::getDateFormated($item->weekstart), ' - ', CommonUtils::getDateFormated($item->weekend); ?>)</a></td>
                <td class="right" style="border-left: black solid thin" ><?php echo number_format($item->dayCost, 2, ",", ".")   ; ?></td>
                <td class="right" ><?php echo number_format($item->overCost,  2, ",", "."); ?></td>
				<td class="right" ><?php echo number_format($item->sumInsurance,  2, ",", "."); ?></td>
                <td class="right" ><?php echo number_format($item->amount, 2, ",", "."); ?></td>
            </tr>
            <?php 
                $sDay += $item->dayCost;
                $sOver += $item->overCost;
                $sInsurance += $item->sumInsurance;
				$sTotal += $item->amount;
                endforeach; 
                unset($item);
            ?>
            
           <tr style="border-top:2px solid black;">
                <td class="right" ><strong><?php echo JText::_('COM_ELGERGON_TOTAL_SUM'); ?></strong></td>
                <td class="right" ><strong><?php echo number_format($sDay, 2, ",", "."); ?></strong></td>
                <td class="right" ><strong><?php echo number_format($sOver, 2, ",", "."); ?></strong></td>
				<td class="right" ><strong><?php echo number_format($sInsurance, 2, ",", "."); ?></strong></td>
                <td class="right" ><strong><?php echo number_format($sTotal, 2, ",", "."); ?></strong></td>
            </tr>
        <?php else: ?>
        <tr>
            <td colspan="5"><?php echo JText::_('COM_ELG_NO_RECORDS'); ?></td>
        </tr>
        <?php endif; ?>
        </tbody>
    </table>
        
    
</div>
