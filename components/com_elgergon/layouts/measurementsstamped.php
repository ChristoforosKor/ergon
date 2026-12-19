<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Stamped Floor layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<h4><?php echo JText::_('COM_ELGERGON_MEASURES'); ?></h4>
    <table  class="table" >
           
            <tr>
                <td colspan="2" >
                    <div class="formelm cols" >
                        
                        <div class="col3d" >
                          
                           <table class="table table-bordered" >
                               <caption class="text-info" ><?php echo JText::_('COM_ELG_ERGON_HYSPOMETRIES') ?></caption>
                                <?php 
                                    $dh = $this->state->get('measurementsHypsometries');
                                    require 'hypsometriesi.php' 
                                ?>
                               
                                 <tfoot>
                                    <tr  class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_MEAN_THICK_HEIGHT') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php  $meanL = ($sh / $cnh); echo number_format( $meanL, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        <div class="col3d" >
                           
                           <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELGERGON_STAMPED_MOLD_METERS') ?></caption>
                                <?php 
                                    $dh = $this->state->get('moldMeters');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr  class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $sd = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sd, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        
                        <div class="col3d" >
                           
                           <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELGERGON_AREA_SM') ?></caption>
                                <?php 
                                    $dh = $this->state->get('areaSM');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr  class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $sa = round($sh, 2, PHP_ROUND_HALF_UP) ; echo number_format( $sa, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                                         
                    </div>                    
                </td>
            </tr>
    </tbody>
</table>
            