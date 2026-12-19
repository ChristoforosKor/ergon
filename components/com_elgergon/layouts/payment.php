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
    <?php require 'partprojecthead.php'; ?>
    
    <h4><?php echo $this->data->set1->proposalTitle; ?></h4>
    <table class="table ">
        <?php
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
        ?>
        
        <?php require JPATH_COMPONENT_SITE . '/layouts/paymentitem.php'; ?>
       
    </table>
    <div style="padding:0 2em 0 2em">
        <div class="pull-left">
            O παραδίδων
        </div>
         <div class="pull-right">
           Ο παραλαβών
        </div>
    </div>
</div>
