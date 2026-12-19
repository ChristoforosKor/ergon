<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Photo item layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>

    <div class="elg-column c3">
        <div class="formelm">
            <img src="images/elgergon/<?php echo $this->data->id . '_med.' . $this->data->photoExt ?>" /> 
        </div>
        <div class="formelm" >
            <?php echo $this->data->photoLegend; ?>
        </div>
        <div class="formelm c2" >
            <?php echo $this->data->photoComments; ?>
        </div>
   
   </div>


