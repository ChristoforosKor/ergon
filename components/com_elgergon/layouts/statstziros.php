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
 
 $sums = array();
 $pts= array(0=>1, 1=>6, 2=>5, 3=>8, 4=>2, 5=>9, 6=>7, 7=>15, 8=>4);
 
?>
<div class="elg">
    <h2>
        <?php echo JText::_('COM_ELGERGON_STATS') ?>
    </h2>
    <div class="filters" >
        <form method="post" action="index.php?option=com_elgergon&view=statstziros&layout=statstziros&controller=statstziros" >
        <div class="com-md-4 form-group">
            <?php echo $this->fStats->getLabel('year') . $this->fStats->getInput('year')  ?>
        </div>
        <div class="col-md-4 form-group">
            <?php echo $this->fStats->getLabel('idProjectType') . $this->fStats->getInput('idProjectType')  ?>
        </div>
            <button class="btn btn-primary no-print"><?php echo JText::_('COM_ELG_FIND'); ?></button>
        </form>
    </div>
    <div class="clear-fix" ></div>
    <div class="tziros">
        <div>
            <button type="button" class="btn no-print" onclick="window.print()"><?php echo JText::_('COM_ELG_PRINT'); ?></button>
        </div>
       
       
        <div class="clearfix"></div>
        <?php
           
            foreach($pts  as $pt):
                if( isset( $this->st1[$pt] ) ):
        ?>
        <table class="table table-striped table-bordered" >
            <caption><?php echo $this->st1[$pt]['label']; ?></caption>
            <thead>
                <th ><?php echo JText::_('COM_ELG_ERGON_MONTH'); ?></th>
                <th ><?php echo JText::_('COM_ELGERGON_COUNT');?></th>
                <th class="right" ><?php echo JText::_('COM_ELGERGON_VALUE'); ?></th>
                <th class="right" ><?php echo JText::_('COM_ELGERGON_COMMISSION'); ?></th>
                <th class="right" ><?php echo JText::_('COM_ELGERGON_MATERIALS'); ?></th>
                <th class="right" ><?php echo JText::_('COM_ELGERGON_SALLARIES'); ?></th>
                <th class="right" ><?php echo JText::_('COM_ELGERGON_PROFIT'); ?></th>
                <th class="right" >%</th>
            </thead>
            <tfoot>
                 <tr>
                    <th><?php echo JText::_('COM_ELGERGON_SUM');?></th>
                    <th class="right"><?php echo $this->sum1[$pt][5];?></th>
                    <th class="right"><?php echo number_format($this->sum1[$pt][0], 2, ',', '.'), ($this->s1Axia > 0 ? '<br />' . number_format((($this->sum1[$pt][0] / $this->s1Axia) * 100), 2, ',', '.') : '0,00'), '%';?></th>
                    <th class="right"><?php echo number_format($this->sum1[$pt][1], 2, ',', '.'); ?></th>
                    <th class="right"><?php echo number_format($this->sum1[$pt][2], 2, ',', '.'); ?></th>
                    <th class="right"><?php echo number_format($this->sum1[$pt][3], 2, ',', '.'); ?></th>
                    <th class="right"><?php echo number_format($this->sum1[$pt][4], 2, ',', '.'); ?></th>
                    <th class="right"><?php echo number_format(($this->sum1[$pt][4] ===0 ? 0 : ($this->sum1[$pt][4] / $this->sum1[$pt][0]) * 100), 2, ',', '.'); ?>%</th>
                </tr>
            </tfoot>
            <?php
            /**
            * $values: 0=>cost(καθαρή αξία), 1=>commission (Προμήθεια), 3=> material, 4=>salaries, 5=>profit
            **/
            ?>
            <tbody>
                <?php foreach($this->st1[$pt]['data'] as $month=>$values): ?>
                <tr>
                    <td class="right"><?php echo $month; ?></td>
                    <td class="right"><?php echo $values[6]; ?></td>
                    <td class="right" ><?php echo number_format($values[0], 2, ',', '.'), ($this->s1Axia > 0 ? '<br />' . number_format((($values[0] / $this->s1Axia) * 100), 2, ',', '.') : '0,00'), '%' ; ?></td>
                    <td class="right" ><?php echo number_format($values[1], 2, ',', '.'); ?></td>
                    <td class="right" ><?php echo number_format($values[2], 2, ',', '.'); ?></td>
                    <td class="right" ><?php echo number_format($values[3], 2, ',', '.'); ?></td>
                    <td class="right" ><?php echo number_format($values[4], 2, ',', '.') ; ?></td>
                    <td class="right" ><?php echo number_format($values[5], 2, ',', '.'); ?>%</td>
                </tr>
                <?php endforeach;
                unset($month);
                unset($value);
                ?>
            </tbody>
        </table>
         <br />
         
        <?php 
                endif; //project type exists
            endforeach;  // loop through project types
            unset($pt);
            
        ?>
         <table class="table table-bordered teble-striped">
             <caption>Σύνολο</caption>
             <tbody>
                <tr>
                    <th><?php echo JText::_('COM_ELGERGON_COUNT');?></th><td class="right" ><?php echo $this->s1Population; ?></td>
                </tr>
                <tr>
                    <th>Καθαρή Αξία</th><td class="right" ><?php echo number_format($this->s1Axia, 2, ",", "."); ?></td>
                </tr>
                <tr>
                    <th>Προμήθεια</th><td class="right" ><?php echo number_format($this->s1Comision, 2, ",", "."); ?></td>
                </tr>
                <tr>
                    <th>Υλικά</th><td class="right" ><?php echo number_format($this->s1Material, 2, ",", "."); ?></td>
                </tr>
                <tr>
                    <th>Μισθοί</th><td class="right" ><?php echo number_format($this->s1Salary, 2, ",", "."); ?></td>
                </tr>
                <tr>
                    <th>Κέρδος</th><td class="right" ><?php echo number_format($this->s1Profit, 2, ",", "."); ?></td>
                </tr>
                <tr >
                    <th>%</th><td class="right"  ><?php echo number_format(($this->s1Profit === 0 ? 0 : ($this->s1Profit / $this->s1Axia) * 100 ) , 2, ",", "."); ?>%</td>
                </tr>
             </tbody>
         </table>
        <div class="clearfix"></div>
       
        <table class="table table-striped table-bordered" id="statsProfits" >
            <caption>KΕΡΔΗ</caption>
             
            <thead>
                <th>ΜΗΝ.</th>
                <th>ΘΕΡΜΟΜΟΝΩΣ ΔΩΜΑΤΟΣ</th>
                <th>ΣΤΕΓΑΝΟΠΟΙΗΣΗ ΑΣΦΑΛΤΙΚΕΣ ΜΕΜΒΡΑΝΕΣ</th>
                <th>ΥΔΡΟΡΟΕΣ</th>
                <th>ΣΤΑΜΠΩΤΑ</th>
                <th>ΘΕΡΜΟΠΡΟΣΩΨΕΙΣ</th>
                <th>ΣΥΝΤΗΡΗΣΗ ΤΑΡΑΤΣΩΝ</th>
                <th>ΥΠΕΡΥΨΩΣΗ ΔΑΠΕΔΟΥ</th>
                <th>ΣΤΕΓΑΝΟΠΟΙΗΣΗ ΒΑΤΟΥ ΔΩΜΑΤΟΣ</th>
                <th>ΣΤΕΓΑΝΟΠΟΙΗΣΗ ΥΠΟΓΕΙΟΥ</th>
                <th>ΣΥΝΟΛΟ</th>
            </thead>
            <tfoot>
                <tr>
                    <td>Σύνολο</td>
                    <?php 
                        foreach($this->st2SP as $sp): ?>
                    <th class="right"><?php echo number_format($sp, 2, ',', '.'), ' <br />', number_format((($sp / $this->st2Tot) * 100), 2, ',', '.'), '%' ; ?></th>   
                    <?php
                        endforeach;
                        unset($sp);
                    ?>
                    <th class="right"><?php echo  number_format($this->st2Tot, 2, ',', '.'); ?></th>
                </tr>
            </tfoot>
            <tbody>
                <?php 
                  
                    for($m = 1; $m <13; $m++): ?>
                <tr>
                    <td><?php echo $m; ?></td>
                    <?php 
                        foreach($pts as $key=>$pt): 
                    ?>
                        <td class="right"><?php echo (isset($this->st2[$m][$pt]) ? $this->st2[$m][$pt] . ($this->st2SM[$m] > 0 ? '<br />(' . number_format(( ($this->st2[$m][$pt] / $this->st2SM[$m]) * 100), 2, ",", ".") . '%) ' : '') : 0); ?></td>
                    <?php    
                        endforeach;
                        unset($pt);
                    ?>
                    <td class="right"><?php echo number_format($this->st2SM[$m], 2, ',', '.')?></td>
                </tr>
                <?php
                   
                    
                    endfor; 
                    ?>
                
            </tbody>
        </table>
        <div>
            <button type="button" class="btn no-print" onclick="window.print()"><?php echo JText::_('COM_ELG_PRINT'); ?></button>
        </div>
    </div>    
</div>
