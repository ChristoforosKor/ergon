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
      <tbody>    
            <tr>
                <td>
                    <div class="col3d" >
                   <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELG_ERGON_HYSPOMETRIES') ?></caption>
                                <?php 
                                    $dh = $this->state->get('measuremetnshypsometries');
                                    require 'hypsometriesi.php' 
                                ?>
                               
                                 <tfoot>
                                    <tr class="success" style="font-weight:bold">
                                        <td  >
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
                               <caption class="text-info" ><?php echo JText::_('COM_ELGERGON_DOMA_AREA') ?> m<sup>2</sup></caption>
                                <?php 
                                    $unit = "m <sup>2</sup>";
                                    $dh = $this->state->get('measurementsarea');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_AREA_PURE') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $sa = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sa, 2, ",", ".") . ' m<sup>2</sup>' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        <div class="col3d">    
                        
                           <table class="info hipsometries" >
                               <caption class="text-info" ><?php echo JText::_('COM_ELGERGON_DOMA_PERIMTRIC') ?> m<sup>2</sup></caption>
                                <?php
                                    $unit = "m <sup>2</sup>";
                                    $dh = $this->state->get('measurementsPerimeter');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr class="success" style="font-weight:bold">
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $sp = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sp, 2, ",", ".") . ' m<sup>2</sup>' ;?>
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
            <tr class="success">
                <td>
                   
                        <?php echo JText::_('COM_ELGERGON_AREA_TOTAL'); ?>
                    
                </td>
                <td class="right"  >
                    <strong>
                        <?php $calcedArea = $sa  +  $sp; echo(number_format($calcedArea, 2, ",", ".")) . ' m<sup>2</sup>' ?>
                    </strong>
                </td>
            </tr>
             <tr class="success" >
                <td>
                   
                        <?php echo JText::_('COM_ELGERGON_TOTAL_PROJECT_VOLUME'); ?>
                    
                </td>
                <td class="right" >
                    <strong><?php echo  number_format(($meanL * $sa ), 2, ",", ".") . ' m<sup>3</sup>' ?></strong>
                </td>
            </tr>
       </tbody>
    </table>
    </div>
    