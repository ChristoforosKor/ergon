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
<div class="elg">
    <h2>
        <?php echo JText::_('COM_ELGERGON_MATERIALS') ?>
    </h2>
    <?php
        $implementationDates  =1;
        $paymentDates = 0;
        $showMaterial = 1;
        $showTelephone = 0;
        require 'partfilters.php'; 
        ?>
    <h3><?php echo JText::_('COM_ELGERGON_MATERIALS_COST') ?></h3>
     <?php 
        $data = $this->data->set1;
        $showProject = true;
        require 'materialspart.php' 
    ?>
    <?php /**
    <h3><?php echo JText::_('COM_ELGERGON_MATERIALS_QUANTITIES') ?></h3>
    <?php 
        $data = $this->data->set2;
         require 'materialspartquantities.php' 
    */ ?>
    
</div>
