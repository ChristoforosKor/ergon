<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
defined('_JEXEC') or die('Restricted access');

/**
 * project head layout.
 * @package e-logism.joomla.ergon.site
 * @subpackage layouts
 * @author Christoforos J. Korifidis
 * 
 */
if (!isset($showConnstuctionYear)) {
    $showConnstuctionYear = true;
}
?>
<div class="row">
    <?php if ($showConnstuctionYear) : ?>
        <div class="span4">
            <?php echo $this->forms['datathermalcommon']->getLabel('construction_year'), ' ', $this->forms['datathermalcommon']->getInput('construction_year'); ?>
        </div>
    <?php endif; ?>
    <div class="span4">
        <?php echo $this->forms['datathermalcommon']->getLabel('power_provider_id'), ' ', $this->forms['datathermalcommon']->getInput('power_provider_id'); ?>
    </div>
    <div class="span4">
        <?php echo $this->forms['datathermalcommon']->getLabel('cooling_system_id'), ' ', $this->forms['datathermalcommon']->getInput('cooling_system_id'); ?>
    </div>
</div>
<div class="row">
    <div class="span4">
        <?php echo $this->forms['datathermalcommon']->getLabel('heat_system_id'), ' ', $this->forms['datathermalcommon']->getInput('heat_system_id'); ?>
    </div>
    <div class="span4">
        <?php echo $this->forms['datathermalcommon']->getLabel('gaz_provider_id'), ' ', $this->forms['datathermalcommon']->getInput('gaz_provider_id'); ?>

    </div>   
</div>