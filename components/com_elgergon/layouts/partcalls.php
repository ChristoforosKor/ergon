<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 /**
  * Calls list partial  html layout.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */

?>

    <table class="list" >
       <?php
            $htmlIndex = 'calls';
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
        ?>
        <thead>
            <tr>
                <td><?php echo JText::_('COM_ELGERGON_DATE') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_ID_PROJECTSTATE') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_CUSTOMER_USER') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_DURATION') ?></td>
            </tr>
        </thead>
        <tbody>
            <?php 
                $data = $this->dataCalls;
               $idProject = $this->idProject;
                if(count($data)) :
                    foreach($data as $item): 
             ?>
            <tr>
                <td class="right" >
                    <a href="<?php echo JRoute::_($this->commonUrl . '&view=call&id=' . $item->id . '&idProjectState=' . $item->idProjectState . '&idProject=' . $idProject)?>" ><?php echo commonUtils::getDateFormated($item->callDate)  ?></a>
                </td>
                <td>
                    <a href="<?php echo JRoute::_($this->commonUrl . '&view=appointment&id=' . $item->idProjectState)?>" ><?php echo commonUtils::getNumWithZeros($item->idProjectState) ?></a>
                </td>
                 <td>
                   <?php echo $item->name ?>
                </td>
                <td>
                   <?php echo $item->callDuration ?>
                </td>
            </tr>
                <?php 
                    endforeach; 
                else:    
                    echo '<tr><td colspan="4" >' . JText::_('COM_ELGERGON_NO_RECORDS_FOUND') . '</td></tr>';
                endif;
                ?>
            
        </tbody>
    </table>

