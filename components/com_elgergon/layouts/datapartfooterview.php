<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
defined('_JEXEC') or die('Restricted access');

/**
 * Next step partial layout fof forms in technician data step.
 * @package e-logism.joomla.ergon.site
 * @subpackage layouts
 * @author Christoforos J. Korifidis
 * 
 */
?>

<div class="no-print hidden-print" >
    <p>
        <span class="label label-info"><?php echo JText::_('COM_ELGERGON_NEXT_STEP') ?></span><br /> 
        <?php echo ' ' . $this->data->dataFooter->nextStep; ?>
    </p>
    <?php if ($this->data->dataFooter->idNextStep == 3) : ?>
        <p> 
            <span class="label label-info"><?php echo JText::_('COM_ELGERGON_APPOINTMENT_TYPE') ?></span><br />
            <?php echo ' ' . $this->data->dataFooter->appointmentType; ?>
        <p> 
            <span class="label label-info"><?php echo JText::_('COM_ELGERGON_DATE_PROGRAMMED_APPOINTMENT') ?></span><br />
            <?php echo ' ' . CommonUtils::getDateFormated($this->data->dataFooter->appointmentDate, 'd /m /Y H:i:s'); ?> 
            -  
            <?php echo ' ' . CommonUtils::getDateFormated($this->data->dataFooter->appointmentDateTo, 'd /m /Y H:i:s'); ?>
        </p>
    <?php elseif ($this->data->dataFooter->idNextStep == 4): ?> 
        <p> 
            <span class="label label-info"><?php echo JText::_('COM_ELGERGON_EMAIL_SEND') ?></span><br />
            <?php echo ' ' . $this->data->dataFooter->sendMail; ?>
        </p>
        <p> 
            <span class="label label-info"><?php echo JText::_('COM_ELGERGON_FAX_SEND') ?></span><br />
            <?php echo $this->data->dataFooter->sendFax; ?>
        </p>
    <?php elseif ($this->data->dataFooter->idNextStep == 8): ?>
        <p> 
            <span class="label label-info"><?php echo JText::_('COM_ELGERGON_ADDRESS_SEND') ?></span>
            <?php echo $this->data->dataFooter->sendAddress; ?>
        </p>

    <?php endif; ?>

    <p>
        <span class="label label-info" > <?php echo JText::_('COM_ELGERGON_COMMENTS') ?></span><br />
        <?php echo nl2br($this->data->dataFooter->stateComments); ?>
    </p>
</div>