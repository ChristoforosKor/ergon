<?php
/*------------------------------------------------------------------------
# com_elgalocrm - e-logism job agency
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
defined('_JEXEC') or die('Restricted access');
?>

<div class="elg">
    <h2><?php echo JText::_('COM_ELGERGASIA_EMPLOYERS'); ?></h2>
    <form method="post" action="<?php echo $this->formAction ?>" id="adminForm">
        <input type="hidden" name="filter_order" value="<?php echo $this->filter_order ?>" />
        <input type="hidden" name="filter_order_Dir" value="<?php echo $this->filter_order_Dir ?>" />
        <input type="hidden" name="task" value="" />
        <?php echo JHtml::_('form.token'); ?>
        <div class="form">
            <fieldset class="c3">
                <legend><?php echo JText::_('COM_ELGERGASIA_FILTERS_SEARCH'); ?></legend>
            </fieldset>
        </div>
    </form>
</div>