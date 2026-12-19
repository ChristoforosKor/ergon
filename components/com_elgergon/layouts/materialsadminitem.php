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
        <?php echo JText::_('COM_ELGERGON_CODE') ?>
    </th>
    <td>
        <?php echo $this->data->material->code; ?>
    </td>

</tr>
<tr>

    <th>
        <?php echo JText::_('COM_ELGERGON_MATERIAL') ?>
    </th>
    <td>
        <?php echo $this->data->material->material; ?>
    </td>

</tr>
<tr>

    <th>
        <?php echo JText::_('COM_ELGERGON_PROJECT_TYPE') ?>
    </th>
    <td>
        <?php echo $this->data->material->projectType; ?>
    </td>

</tr>

<tr>

    <th>
        <?php echo JText::_('COM_ELGERGON_UNIT') ?>
    </th>
    <td>
        <?php echo $this->data->material->materialunit; ?>
    </td>

</tr>
<tr>

    <th>
        <?php echo JText::_('COM_ELGERGON_UNIT_PRICE') ?>
    </th>
    <td>
        <?php echo $this->data->material->unitprice; ?>
    </td>

</tr>



