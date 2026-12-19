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
                <td>
                    <div class="col3d" >
                           
                           <table class="table table-bordered" >
                               <caption class="text-info" ><?php echo JText::_('COM_ELGERGON_THERMAL_METERS') ?></caption>
                                <?php 
                                    $dh = $this->state->get('hypsometriesArea');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr  class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php  $sa = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sa, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        <div class="col3d" >
                           
                           <table class="table table-bordered" >
                               <caption class="text-info" ><?php echo JText::_('COM_ELGERGON_THERMAL_FRAME_METERS') ?></caption>
                                <?php 
                                    $dh = $this->state->get('hypsometriesFrames');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr  class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php  $sf = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sf, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        <div class="col3d" >
                          
                           <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELGERGON_THERMAL_CORNERSTUFF') ?></caption>
                                <?php 
                                    $dh = $this->state->get('hypsometriesCornerStuf');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr  class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $scs = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $scs, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                </td>
            </tr>
    </tbody>
</table>
   <table class="table" >
       <tbody>
           <tr>
               <td>
                        <div class="col3d" >
                           
                           <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELGERGON_THERMAL_SKOTIES') ?></caption>
                                <?php 
                                    $dh = $this->state->get('hypsometriesSkoties');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr  class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $ssk = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $ssk, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        <div class="col3d" >
                          
                           <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELGERGON_THERMAL_KORNIZES') ?></caption>
                                <?php 
                                    $dh = $this->state->get('hypsometriesKornizes');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr  class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $sk = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sk, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        <div class="col3d" >
                           
                           <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELGERGON_THERMAL_BOXPIPES') ?></caption>
                                <?php 
                                    $dh = $this->state->get('hypsometriesBoxPipes');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr  class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $sb = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sb, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                    </td>
                </tr>
       </tbody>
   </table>
   <table class="table">
       <tbody>
           <tr>
               <td>
                   <div class="col3d" >
                     <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELGERGON_MEASUREMENTS_LAMPADES') ?></caption>
                                <?php 
                                    $dh = $this->state->get('hypsometriesLampades');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr class="success" style="font-weight:bold"  >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $sl = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sl, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>           
                </td>
            </tr>
       </tbody>
   </table>
  <div style="width:95%" >
    <h4><?php echo JText::_('COM_ELGERGON_MEASURES_RESULTS'); ?></h4>
    <table class="table table-border">
       
            <tr class="success" >
               <td>
                   <?php echo JText::_('COM_ELGERGON_THERMAL_CLEAR_METERS') ?>
               </td>
               <td class="right">
                          <strong><?php echo  number_format($sa-$sf, 2, ",", "."); ?> m</strong>
                    
               </td>
        </tr>
        </tbody>
         
     </table>
  </div>
    