<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * langth width layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>

    <table class="info hipsometries" >
     
        <tbody class="list" >
            <?php 
            $dhi = $this->hyspometriesi;
            $ssm = 0;
  
            foreach($dhi as $item) : ?>
            <tr>
                <td class="right" style="width: 10%">
                    <?php 
                        $hm = $item->hypsometry / 100; 
                        $lm = $item->length2 / 100; 
                        $smi = $hm * $lm; echo number_format($hm, 2, ",", ".") .' m x ' . number_format($lm, 2, ",", ".") . ' m = ' . number_format($smi, 2, ",", ".") . ' m<sup>2</sup>' ?>
                </td>
               
            </tr>
            <?php 
                $ssm += $smi;
                endforeach; 
                unset($item);
                ?>
           
            <tr>
                <th class="right" colspan="2" >
                    <?php echo Jtext::_('COM_ELGERGON_AREA_TOTAL')  . ': ' . number_format($ssm, 2, ",", ".") . ' m<sup>2</sup>'; ?>
                </td>
            </tr>
            
        </tbody>
   </table>

