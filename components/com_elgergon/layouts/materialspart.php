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
 if(!isset($smtype)) $smtype = 0;
 if($showProject) :
    $colSpan1 = "3";
    $colSpan2 = "12";
    $colSpan3 = "6";
else:
    $colSpan1 = "2";
    $colSpan2 = "11";
    $colSpan3 = "4";
 endif;
?>


    <table class="table table-bordered table-striped condensed-list" >
        <thead>
            <tr  >
                <td style="text-align:center" rowspan="2" ><?php echo JText::_('COM_ELGERGON_DATE'); ?></td>
                <?php if($showProject): ?>
                <td  style="text-align:center" rowspan="2" ><?php echo JText::_('COM_ELGERGON_PROJECT') ?></td>
                <?php endif; ?>
                <td style="text-align:center" rowspan="2" ><?php echo JText::_('COM_ELGERGON_MATERIAL') ?></td>
                <td style="text-align:center" rowspan="2" ><?php echo JText::_('COM_ELGERGON_UNIT'); ?></td>
               
                <td style="text-align:center" colspan="3" ><?php echo JText::_('COM_ELGERGON_QUANTITY'); ?></td>
                 <td style="text-align:center" rowspan="2" ><?php echo JText::_('COM_ELGERGON_UNIT_PRICE'); ?></td>
                <td rowspan="2" style="border-right:2px solid black;" ><?php echo JText::_('COM_ELGERGON_COST'); ?></td>
                <td colspan="<?php echo $colSpan1 ?>"><?php echo JText::_('COM_ELGERGON_RUNNING_TOTALS'); ?></td>
            </tr>
            <tr>
                <td style="text-align:center" >ΑΠΕΣΤ.</td>
                <td style="text-align:center" >ΕΠΙΣΤΡ.</td>
                <td style="text-align:center" >ΣΥΝ.</td>
                <?php if($showProject): ?>
                <td style="text-align:center" ><?php echo JText::_('COM_ELGERGON_PROJECT_OFF'); ?></td>
                <?php endif; ?>
                <td style="text-align:center" ><?php echo JText::_('COM_ELGERGON_DATE_OFF'); ?></td>
              
                <td style="text-align:center" ><?php echo JText::_('COM_ELGERGON_SUMS'); ?></td>                
            </tr>
            
        </thead>
       
        <?php if(count($data)>0): ?>
        <tbody>
        <?php
            $lDate  ='';
            $lProject='';
           
            $sDate =0;
            $sProject = 0;
            $sTotal = 0;
            $sQuantity = 0;
            $pStyle = '';
                    
            foreach($data as $item): 
                $tDate = CommonUtils::getDateFormated($item->implementationDate, 'd/m/Y');
                $dStyle = '';
                $pStyle = '';
                if($lDate != $tDate )
                {
                    $lDate = $tDate;
                    $sDate = 0;
                    $sProject = 0;
                 
                    $dStyle = ' style="border-top: 2px solid black;" ';
                }
                if($lProject != $item->idProject)
                {
                    $lProject = $item->idProject;
                    $sProject = 0;
                 
                    $pStyle = ' style="border-top: 1px dashed black;" ';
                }
                
                
                $sDate += $item->cost;
                $sProject += $item->cost;
                $sTotal += $item->cost;
                
                ?>
            <tr <?php echo ($dStyle != '' ? $dStyle:( $pStyle !='' ? $pStyle : '')); ?> >
                <td style="font-size:smaller"><?php echo $item->projectStep, '<br />',$tDate; ?></td>
                <?php if($showProject):  ?>
                <td><a href="<?php echo $this->commonUrl . "&view=project&id=" . $item->idProject ?>#materialcost" ><?php echo $item->idProject, '<br /> (', $item->projectType, ') <br />', $item->surname, ' ', $item->firstName; ?></a></td>
                <?php endif; ?>
                <td><?php echo $item->material; ?></td>
                <td><?php echo $item->materialunit; ?></td>
                 
                <td class="right" ><?php echo $item->quantity; ?></td>
                <td class="right"  ><?php echo $item->quantitym; ?></td>
                <td class="right" ><span class="text-"><?php $sQuantity += ($item->quantity + $item->quantitym); echo $item->quantity + $item->quantitym; ?></span></td>
                <td class="right " ><?php echo number_format($item->unitPrice, 2, ",", "."); ?></td>
                <td class="right" style="border-right:2px solid black;" ><?php echo number_format($item->cost, 2, ",", "."); ?></td>
                <?php if($showProject):  ?>
                 <td class="right" ><?php echo number_format($sProject, 2, ",", "."); ?></td>
                <?php endif; ?>
                <td class="right" ><?php echo number_format($sDate, 2, ",", "."); ?></td>
              
                <td class="right" ><?php echo number_format($sTotal, 2, ",", "."); ?></td>
            </tr>
                <?php endforeach; ?>
            
           <tr style="border-top:2px solid black;">
                <td><strong><?php echo JText::_('COM_ELGERGON_TOTAL_SUM'); ?></strong></td>
              
                <?php if($showProject): ?>
                <td></td>
                <?php endif; ?>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td  class="right" ><strong><?php /**echo number_format($sQuantity, 2, ",", "."); **/ ?></strong></td>
                <td></td>
                <td></td>
                <?php if($showProject): ?>
                <td></td>
                <?php endif; ?>
                <td></td>
                <td class="right" ><strong><?php echo number_format($sTotal, 2, ",", "."); ?></strong></td>
            </tr>
        <?php else: ?>
        <tr>
            <td colspan="<?php echo $colSpan2 ?>"><?php echo JText::_('COM_ELG_NO_RECORDS'); ?></td>
        </tr>
        <?php endif; ?>
        </tbody>
    </table>