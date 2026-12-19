<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 /**
  * Projects awaiting list html layout.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */

?>

<div class="elg">
    <table class="list" >
        <thead>
            <tr>
                <td><?php echo JText::_('COM_ELG_ID') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_DATE') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_PROJECT_TYPE') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_STEP') ?></td>
            </tr>
        </thead>
        <tbody>
            <?php 
                $data = $this->set1;
                if(count($data) > 0):
                    $lastState = '';
           
                foreach($data as $item): 
             ?>
            <?php 
                if($lastState!= $item->projectState ) : ?>
                
            <tr>
                <th colspan="4" style="border: 1px solid black;border-collapse: collapse"><?php echo $item->projectState ?> </th>
            </tr>
            <?php
                $lastState = $item->projectState;
                endif;
            ?>
            <tr>
                <td class="right" >
                    <a href="<?php echo JRoute::_($this->commonUrl . '&view=project&id=' . $item->idProject)?>" ><?php echo CommonUtils::getNumWithZeros($item->idProject) ?></a>
                </td>
                <td>
                    <?php echo $item->stateDate ?>
                </td>
                 <td>
                   <?php echo $item->projectType ?>
                </td>
                <td>
                   <?php echo $item->projectStep ?>
                </td>
            </tr>
            <?php endforeach; 
                else :
                    echo '<tr><td colspan="4">' . JText::_('COM_ELGERGON_NO_AWAITING_PROJECTS') .'</td></tr>';
                endif;
            ?>
            
    </table>
</div>
