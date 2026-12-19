<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * measurements vato doma layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<h4><?php echo JText::_('COM_ELGERGON_MEASURES'); ?></h4>
    <table class="table">
       <tbody>
        <tr>
             <td>
                    
                        
                        <div class="col3d" >
                          
                           <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELG_ERGON_HYSPOMETRIES') ?></caption>
                                <?php 
                                    $dh = $this->state->get('measurementsHypsometriesOutside');
                                    require 'hypsometriesi.php' 
                                ?>
                               
                                 <tfoot>
                                    <tr class="success" style="font-weight:bold">
                                        <td >
                                            <?php  echo  JText::_('COM_ELGERGON_MEAN_VALUE') . ': '; ?>
                                        </td>
                                        <td class="right">
                                            <?php  
                                                $meanL = ($sh / $cnh); echo number_format( $meanL, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        <div class="col3d" >
                           
                           <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELG_ERGON_HYSPOMETRIES_INSIDE') ?></caption>
                                <?php 
                                    $dh = $this->state->get('measurementsHypsometriesInside');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $meanLi = ($sh / $cnh); echo number_format( $meanLi, 2, ",", ".") . ' m'  ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        
                        
                        <div class="col3d" >
                           
                           <table class="table table-bordered" >
                               <caption class="text-info" ><?php echo JText::_('COM_ELGERGON_SQUARE_METERS') ?></caption>
                                <?php 
                                    $dh = $this->state->get('measurementAreaOutside');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $sa = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sa, 2, ",", ".") . ' m' ;?>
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
                               <caption class="text-info"><?php echo JText::_('COM_ELGERGON_SQUARE_METERS_INSIDE') ?></caption>
                                <?php 
                                    $dh = $this->state->get('measurementAreaInside');
                                    require 'hypsometriesi.php' 
                                ?>
                                
                                  <tfoot>
                                    <tr  class="success" style="font-weight:bold">
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $sai = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sai, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        
                      
                                          
                        <div class="col3d" >
                           
                           <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELGERGON_PERIMTRIC') ?></caption>
                                <?php 
                                    $dh = $this->state->get('measurementPerimetricOutside');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr   class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $sp = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sp, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                        </div>
                        <div class="col3d" >
                           
                           <table class="table table-bordered" >
                               <caption class="text-info"><?php echo JText::_('COM_ELGERGON_PERIMTRIC_INSIDE') ?></caption>
                                <?php 
                                    $dh = $this->state->get('measurementPerimetricInside');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr   class="success" style="font-weight:bold" >
                                        <td>
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </td>
                                        <td class="right" >
                                            <?php $spi = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $spi, 2, ",", ".") . ' m' ;?>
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
<table class="table table-bordered">
    <tbody>
            <tr class="success"> 
                <td><?php echo JText::_('COM_ELGERGON_TOTAL_AREA');  ?>:</td><td class="right text-success"><strong> <?php echo number_format($sa + $sai, 2, ",", "." );  ?> m<sup>2</sup></strong></td>
            </tr>
            <tr>
                <td><?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_TOTAL_PERIMETRIC');  ?>:</td><td class="right text-success"><strong>  <?php echo number_format($sp + $spi, 2, ",", "." );  ?> m</strong></td>
            </tr>
            <tr class="success">
                <td><?php echo JText::_('COM_ELGERGON_CM_EXTERNAL');  ?>:</td><td class="right text-success"><strong>  <?php $tcminternal = $meanL * $sa ;  echo number_format($tcminternal, 2, ",", "." );  ?> m<sup>3</sup></strong></td>
            </tr>
            <tr>
                <td><?php echo JText::_('COM_ELGERGON_CM_INTERNAL'); ?>: </td><td class="right text-success" ><strong>  <?php $tcmexternal = $meanLi * $sai;  echo number_format( $tcmexternal, 2, "," , "."); ?> m<sup>3</sup></strong></td>
            </tr >        
            <tr class="success">
                <td><?php echo JText::_('COM_ELGERGON_TOTAL_CM_AREA');  ?>: </td><td class="right text-success"><strong> <?php echo number_format( ($tcminternal + $tcmexternal), 2, ",", "." ) ?>  m<sup>3</sup></strong></td>
            </tr>
        </tbody>
    </table>
</div>
   
