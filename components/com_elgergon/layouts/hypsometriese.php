<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * hyspometries layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>

    <table class="info hipsometries" >
       <caption><?php echo JText::_('COM_ELG_ERGON_HYSPOMETRIES') ?></caption>
        <tbody class="list" >
            <?php 
            $dhe = $this->hyspometriese;
            $cnhe =0;
            $she = 0;
            foreach($dhe as $item) : ?>
            <tr>
                <td colspan="2" class="right">
                    <?php echo $item->hypsometry ?> m
                </td>
            </tr>
            <?php 
                $cnhe ++;
                $she += $item->hypsometry;
                endforeach; 
                unset($item);
                ?>
        </tbody>
   </table>

