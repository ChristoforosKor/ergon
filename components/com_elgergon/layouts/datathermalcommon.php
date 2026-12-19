<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * project head layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<div class="row">
    <div class="span12">
        Έτος Κατασκευής: <strong><?php echo  $this -> data -> thermalCommon['construction_year']; ?></strong>
    </div>
</div>
<div class="row">
    <div class="span4">
        Πάροχος Η/Ρ: <strong><?php echo  $this -> data -> thermalCommon ['power_provider']; ?></strong>
    </div>
    <div class="span4">
        Πάροχος Φ/Α: <strong><?php echo  $this -> data -> thermalCommon ['natgaz_provider']; ?></strong>
    </div>
</div>
<div class="row">
    <div class="span4">
        Σύστημα Ψήξης: <strong><?php echo  $this -> data -> thermalCommon ['cooling_system']; ?></strong>
    </div>
    <div class="span4">
        Σύστημα Θέρμανσης: <strong><?php echo  $this -> data -> thermalCommon['heat_system']; ?></strong>
    </div>
</div>


