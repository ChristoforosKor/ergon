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
 
?>
<?php 
        
        $lastDate = '';
        $lastItem = '';
    ?>


    <table class="list" >
        <thead>
            <tr>
               
                <td><?php echo JText::_('COM_ELGERGON_MATERIAL') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_UNIT'); ?></td>
                <td><?php echo JText::_('COM_ELGERGON_MATERIALS_GROUP'); ?></td>
                <th><?php echo JText::_('COM_ELGERGON_DATE'); ?></th>
                <td><?php echo JText::_('COM_ELGERGON_QUANTITY'); ?></td>
                
            </tr>
        </thead>
        <?php if(count($data)>0): ?>
        <tbody>
        <?php
            $showHead = false;
            $showCost = false;
            $sq = 0;
            $st = 0;
            
            foreach($data as $item): 
                if($item->implementationDate != $lastDate):
                    if($lastDate != '') $showCost = true;
                    $lastDate =  $item->implementationDate;
                //    $lastItem = $item->material;
                    $dateData = CommonUtils::getDateFormated($item->implementationDate);
                    $packetData = $sq;
                    $showHead = true;
                    
              //   elseif($item->material != $lastItem):
              //       $lastItem = $item->material;
//                     switch ($lastPacket):
//                        case 0: $packetData = JText::_('COM_ELGERGON_IMPLEMENTATION_REFORMS');
//                            break;
//                        case -1: $packetData = JText::_('COM_ELGERGON_RETURNS_PLURAL');
//                    endswitch;
                  //  $showHead = true;
                   // $dateData ='';
                 endif;
                 if($showHead) :
                     
//                         if($showCost):
//                          //  $spLabel = JText::_('COM_ELGERGON_PART_SUM');
//                          //  $spNo = number_format($sq, 2, ",", "."); 
//                        else:
//                            //$spLabel = '';
//                           // $spNo = '';
//                            $showCost = true;
//                         endif;
                     ?>
            <tr>
                
                <th colspan="3" style="text-align:left;border: 1px solid black;border-collapse: collapse"></th>
                <th class="right" style="border-bottom: 1px solid black;border-collapse: collapse" ><?php echo $spLabel; ?></th>
                <td class="right" style="border-bottom: 1px solid black;border-collapse: collapse" ><?php echo $spNo;?></td>
               
            </tr>
                 <?php
                   // $sp = 0;
                    $showHead = false;
                    endif; ?>
           <tr>
               
                <td><?php echo $item->material; ?></td>
                <td><?php echo $item->materialunit; ?></td>
                <td><?php echo ($item->idPacket == 1? JText::_('COM_ELGERGON_MATERIAL_INITIAL'):($item->idPacket == 2)? JText::_('COM_ELGERGON_IMPLEMENTATION_REFORMS') : JText::_('COM_ELGERGON_RETURNS_PLURAL')); ?></td>
                <td><?php echo CommonUtils::getDateFormated($item->implementationDate); ?></td>
                <td class="right" ><?php echo ($item->idPacket == 1 || $item->idPacket == 2? $item->quantity: (-1 * $item->quantity)) ; ?></td>
                
            </tr>
            <?php
                $sq += $item->quantity;
                $st += $item->quantity;
                endforeach;  /** ?>
            <tr>
                <td></td>
                <th colspan="2" style="text-align:left;border: 1px solid black;border-collapse: collapse"></th>
                <th class="right" style="border-bottom: 1px solid black;border-collapse: collapse" ><?php echo JText::_('COM_ELGERGON_PART_SUM') ?></th>
                <td class="right" style="border-bottom: 1px solid black;border-collapse: collapse" ><?php echo number_format($sq, 2, ",", "."); ?></td>
            </tr>
                 * 
                 */?>
            <tr>
                
                <th colspan="4" class="right" style="border: 1px solid black;border-collapse: collapse" ><?php echo JText::_('COM_ELGERGON_TOTAL_SUM') ?></th>
                <td class="right" style="border-bottom: 1px solid black;border-collapse: collapse" ><?php echo number_format($st, 2, ",", "."); ?></td>
            </tr>
        </tbody>
        <?php else: ?>
        <tr>
            <td colspan="6"><?php echo JText::_('COM_ELG_NO_RECORDS'); ?></td>
        </tr>
        <?php endif; ?>
        
    </table>