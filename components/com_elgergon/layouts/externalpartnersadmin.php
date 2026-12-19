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
 $partners = $this->model->getState()->get('data')->partners;

?>
<div class="elg">
    <h2><?php echo JText::_('COM_ELGERGON_RETURN_PARTNERS_LIST') ?></h2>
   
   <table class="table table-bordered table-striped " >
        <thead>
            <tr  >
                <td style="text-align:center" rowspan="2" ><?php echo JText::_('COM_ELGERGON_PARTNER'); ?></td>
                <td style="text-align:center" rowspan="2" ><?php echo JText::_('COM_ELGERGON_DAYS_PAY') ?></td>
                <td style="text-align:center" rowspan="2" ><?php echo JText::_('COM_ELGERGON_DAY_OVERDUE'); ?></td>
                <td style="text-align:center" rowspan="2" ><?php echo JText::_('COM_ELGERGON_INSURANCE'); ?></td>
                <td style="text-align:center" rowspan="2" ><?php echo JText::_('COM_ELGERGON_COMMUNICATION'); ?></td>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <td colspan="5" >
                    <a href="index.php?option=com_elgergon&view=externalpartnersadminedit" class="btn pull-right btn-primary"><?php echo JText::_('COM_ELG_ADD'); ?></a>
                </td>
            </tr>
        </tfoot>
     
        <tbody>
        <?php   foreach($partners as $partner): ?>
        <tr>
            <td><a href="index.php?option=com_elgergon&view=externalpartnersadminedit&id=<?php echo $partner->id; ?>" class="btn" ><?php echo $partner->externalPartner; ?></a></td>
            <td class="right"><?php echo number_format($partner->payday, 2, ",", "."); ?></td>
            <td class="right"><?php echo number_format($partner->overdue, 2, ",", "."); ?></td>
            <td class="right" ><?php echo number_format($partner->insurance, 2, ",", "."); ?></td>
            <td><?php echo $partner->telephone, '<br />', $partner->email; ?></td>
        </tr>
        <?php 
            endforeach; 
            unset($material);
        ?>
        </tbody>
    </table>
    
</div>
