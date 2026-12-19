<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT . '/models/datautils.php';

$dataUtils = new DataUtils();


 /**
  * Customer layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */


?>
     <h3><?php echo JText::_('COM_ELGERGON_CUSTOMER_DATA') ?></h3>
    <table  class="table">
        <?php if ( !$dataUtils -> isEshopUser() ): ?>
        <tfoot class="no-print">
            <tr>
                <td colspan="3" >
                    
                    <a type="button" class="btn pull-right"  href="index.php?option=com_elgergon&view=customer&id=<?php echo $this->dataProject->idCustomer ?>" ><?php echo JText::_('COM_ELGERGON_RETURN_TO_TAB_CUSTOMER'); ?></a>
                </td>
            </tr>
        </tfoot>
        <?php endif; ?>
        <tbody class="no-zebra" >
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_FULLNAME') ?></p>
                    <p><?php echo $this->dataProject->fullname ?> <span class="badge badge-info"> <?php echo $this -> data -> projectsCount; ?> </span></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROFESSION') ?></p>
                    <p><?php echo $this->dataProject->profession ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_INFORMATION_TOOL') ?></p>
                    <p><?php echo $this->dataProject->informationTool ?></p>
                </td>
            </tr>
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_ADDRESS') ?></p>
                    <p><?php echo '<span style="font-weight: bolder">', JText::_('COM_ELGERGON_MUNICIPALITY'), '</span>: ',$this->dataProject->customerCity, '<br />',  $this->dataProject->customerAddress ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_COMMUNICATION') ?></p>
                    <p><?php echo $this->dataProject->telephone, ' ', $this->dataProject->mobile, '<br />', $this->dataProject->email; ?></p>
                </td>
                <td></td>
            </tr>
        </tbody>
   </table>
    