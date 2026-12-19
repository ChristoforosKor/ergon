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
 
 
?>
<tr>

    <th>
        <?php echo JText::_('COM_ELGERGON_PARTNER') ?>
    </th>
    <td>
        <?php echo $this->data->partner->externalPartner; ?>
    </td>

</tr>
<tr>

    <th>
        <?php echo JText::_('COM_ELGERGON_DAY_PAY') ?>
    </th>
    <td>
        <?php echo $this->data->partner->payday; ?>
    </td>

</tr>
<tr>

    <th>
        <?php echo JText::_('COM_ELGERGON_DAY_OVERDUE') ?>
    </th>
    <td>
        <?php echo $this->data->partner->overdue; ?>
    </td>

</tr>

<tr>

    <th>
        <?php echo JText::_('COM_ELGERGON_INSURANCE') ?>
    </th>
    <td>
        <?php echo $this->data->partner->insurance ?>
    </td>

</tr>
<tr>

    <th>
        <?php echo JText::_('COM_ELGERGON_TELEPHONE') ?>
    </th>
    <td>
        <?php echo $this->data->partner->telephone ?>
    </td>

</tr>

<tr>

    <th>
        <?php echo JText::_('COM_ELGERGON_EMAIL') ?>
    </th>
    <td>
        <?php echo $this->data->partner->email ?>
    </td>

</tr>


