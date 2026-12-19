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
 $sAxia = 0;
 $sComision = 0;
 $sMaterial = 0;
 $sSalary = 0;
 $sProfit = 0;
 $sRest = 0;
?>
<div class="elg">
    <h2>
        <?php echo JText::_('COM_ELGERGON_TZIROS') ?>
    </h2>
    <div class="filters" >
        <form method="post" action="index.php?option=com_elgergon&view=tziros&layout=tziros&controller=tziros" >
        <div class="com-md-4 form-group">
            <?php echo $this->fTziros->getLabel('dateFrom') . $this->fTziros->getInput('dateFrom')  ?>
        </div>
        <div class="col-md-4 form-group ">
            <?php echo $this->fTziros->getLabel('dateTo') . $this->fTziros->getInput('dateTo')  ?>
        </div>
        <div class="col-md-4 form-group">
            <?php echo $this->fTziros->getLabel('idProjectType') . $this->fTziros->getInput('idProjectType')  ?>
        </div>
            <button class="btn btn-primary no-print"><?php echo JText::_('COM_ELG_FIND'); ?></button>
        </form>
    </div>
    <div class="clear-fix" ></div>
    <div class="tziros">
        <div>
            <button type="button" class="btn no-print" onclick="window.print()"><?php echo JText::_('COM_ELG_PRINT'); ?></button>
        </div>
        <br />
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    
                    <th><?php echo JText::_('COM_ELG_AA'); $i=1; ?></th>
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_PROJECT'); ?></th>
                    <th><?php echo JText::_('COM_ELGERGON_PROJECT_TYPE'); ?></th>
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_VALUE'); ?></th>
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_COMMISSION'); ?></th>
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_MATERIALS'); ?></th>
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_SALLARIES'); ?></th>
                    <th class="right" ><?php echo JText::_('COM_ELGERGON_PROFIT'); ?></th>
                    <th class="right" >%</th>
                   
                   <!--  ps.idProject, prs.proposalTitle, proposalFile, jd.id, jd.cost,
            jd.commission, sum(imm.cost) as materialcost, sum(psl.amount) as personelAmount -->
                </tr>
            </thead>
            
            <tbody>
                <?php foreach($this->tzData as $item): ?>
                <tr>
                    <td class="right"><?php echo $i++ ?></td> 
                    <td class="right" ><a target="_blank" href="<?php echo JRoute::_('index.php?option=com_elgergon&Itemid=113&view=projectcost&id=' . $item['idProject']);?>" ><?php echo $item['idProject'] ?></a></td>
                    <td class="right" ><?php echo $item['projectType']; ?><br /><?php echo $item['surname'], ' ', $item['firstname']; ?></td>
                    <td class="right" ><?php echo number_format($item['cost'], 2, ',', '.'); ?></td>
                    <td  class="right" ><?php echo  number_format($item['commission'], 2, ',', '.'); ?></td>
                    <td class="right" ><?php echo  number_format($item['materialCost'], 2, ',', '.'); ?></td>
                    <td  class="right" ><?php echo  number_format($item['personelAmount'], 2, ',', '.'); ?></td>
                    <td  class="right" ><?php  $profit = $item['cost'] - ($item['commission'] + $item['materialCost'] + $item['personelAmount']); echo number_format($profit, 2, ',', '.') ; ?></td>
                    <td  class="right" ><?php echo ($item['cost'] > 0 ? number_format(($profit / $item['cost']) * 100, 2, ',', '.') : ' 0,00'); ?>%</td>
                    
                </tr>
                <?php 
                 $sAxia += $item['cost'];
                $sComision += $item['commission'];
                $sMaterial += $item['materialCost'];
                $sSalary += $item['personelAmount'];
                $sProfit += $profit;
                
                endforeach;
                unset($item);
                ?>
                <tr>
                    <th colspan="3"><?php echo JText::_('COM_ELGERGON_SUM');?></th>
                    <th class="right"><?php echo number_format($sAxia, 2, ',', '.'); ?></th>
                    <th class="right"><?php echo number_format($sComision, 2, ',', '.'); ?></th>
                    <th class="right"><?php echo number_format($sMaterial, 2, ',', '.'); ?></th>
                    <th class="right"><?php echo number_format($sSalary, 2, ',', '.'); ?></th>
                    <th class="right"><?php echo number_format($sProfit, 2, ',', '.'); ?></th>
                   <th class="right"><?php echo ($sAxia > 0 ? number_format(($sProfit / $sAxia) * 100, 2, ',', '.') : '0,00' ); ?>%</th>
                </tr>
            </tbody>
        </table>
        <br />
        <div>
            <button type="button" class="btn no-print" onclick="window.print()"><?php echo JText::_('COM_ELG_PRINT'); ?></button>
        </div>
    </div>
    
</div>
