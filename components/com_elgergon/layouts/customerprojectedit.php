<?php
/*------------------------------------------------------------------------
# com_elgalocrm - e-logism's project managment
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/

defined('_JEXEC') or die('Restricted access');

?>

<div class="elg">
    
    <form method="post" action="<?php echo $this->formsActions['customerproject'] ?>" id="elgform"  novalidate="novalidate" >
        <?php echo JHtml::_('form.token'); ?>
        <div class="form">
            <?php require 'customervisiblefields.php'; ?>
            <div class="clearfix">&nbsp;</div>
            <?php require 'projectfields.php' ?>
        </div>
    </form>
</div>




