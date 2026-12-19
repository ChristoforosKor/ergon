<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Dry basement html layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<h4><?php echo JText::_('COM_ELGERGON_MEASURES'); ?></h4>
    <table  class="table" >
      <tbody>    
        
        <tr>
                <td>                  
                    <div class="col3d" >
                       <table class="table table-bordered" >
                           <caption class="text-info"><?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_EXACT_MEASURE') ?></caption>

                            <?php 
                                $dh = $this->state->get('measurementsadd');
                                require 'hypsometriesi.php' 
                            ?>
                            <tfoot>
                                <tr class="success" style="font-weight:bold" >
                                    <td>
                                        <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                    </td>
                                    <td class="right" >
                                        <?php  $sa = $sh ; echo number_format( $sa, 2, ",", ".") . ' m' ;?>
                                    </td>
                                </tr>
                            </tfoot>
                       </table>
                    </div>                   
                </td>
            </tr>
      </tbody>
    </table>
    
   