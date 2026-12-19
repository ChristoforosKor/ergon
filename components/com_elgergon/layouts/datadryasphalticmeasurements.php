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
<div class="elg">
 
    <?php require 'partprojecthead.php' ?>
   
  
       
  
   
    <table  class="table" >
      <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
         ?>
       
       <tbody   >    
            <?php if($this->data->hasMeasurements) : ?>
                 <tr>
                <td colspan="2">
                    <h3><?php echo JText::_('COM_ELGERGON_MEASURES') ;?></h3>
                </td>
            </tr>
           
             <tr>
                <td colspan="2" >
                   
                          
                           <table class="info hipsometries" >
                               <caption class="text-info"><?php echo JText::_('COM_ELG_ERGON_HYSPOMETRIES') ?></caption>
                                <?php 
                                    $dh = $this->state->get('measuremetnshypsometries');
                                    require 'hypsometriesi.php' 
                                ?>
                               
                                 <tfoot>
                                    <tr>
                                        <th  >
                                            <?php  echo  JText::_('COM_ELGERGON_MEAN_THICK_HEIGHT') . ': '; ?>
                                        </th>
                                        <td class="right text-info" >
                                            <?php  $meanL = ($sh / $cnh); echo number_format( $meanL, 2, ",", ".") . ' m' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                </td>
               
             </tr>
             
             <tr>
                 <td colspan="2"  >
                                              
                           <table class="info hipsometries" >
                               <caption class="text-info" ><?php echo JText::_('COM_ELGERGON_DOMA_AREA') ?> m<sup>2</sup></caption>
                                <?php 
                                    $unit = "m <sup>2</sup>";
                                    $dh = $this->state->get('measurementsarea');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr>
                                        <th  >
                                            <?php  echo  JText::_('COM_ELGERGON_AREA_PURE') . ': '; ?>
                                        </th>
                                        <td class="right text-info" >
                                            <?php $sa = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sa, 2, ",", ".") . ' m<sup>2</sup>' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                 </td>
             </tr>
             <tr>
                 <td colspan="2" >
                           <table class="info hipsometries" >
                               <caption class="text-info" ><?php echo JText::_('COM_ELGERGON_DOMA_PERIMTRIC') ?> m<sup>2</sup></caption>
                                <?php
                                    $unit = "m <sup>2</sup>";
                                    $dh = $this->state->get('measurementsPerimeter');
                                    require 'hypsometriesi.php' 
                                ?>
                                <tfoot>
                                    <tr>
                                        <th >
                                            <?php  echo  JText::_('COM_ELGERGON_SUM') . ': '; ?>
                                        </th>
                                        <td class="right text-info" >
                                            <?php $sp = round($sh, 2, PHP_ROUND_HALF_UP); echo number_format( $sp, 2, ",", ".") . ' m<sup>2</sup>' ;?>
                                        </td>
                                    </tr>
                                </tfoot>
                           </table>
                     
                    
                </td>
            </tr>
            <tr>
                <td>
                    <span class="elg-label text-info" >
                        <?php echo JText::_('COM_ELGERGON_AREA_TOTAL'); ?>
                    </span>
                </td><td class="right"  >
                    <span class="text-info" >
                        <?php $calcedArea = $sa  +  $sp; echo(number_format($calcedArea, 2, ",", ".")) . ' m<sup>2</sup>' ?>
                    </span>
                </td>
            </tr>
             <tr>
                <td>
                    <span class="elg-label text-info" >
                        <?php echo JText::_('COM_ELGERGON_TOTAL_PROJECT_VOLUME'); ?>
                    </span>
                </td>
                <td class="right" >
                    <span class="text-info"><?php echo  number_format(($meanL * $sa ), 2, ",", ".") . ' m<sup>3</sup>' ?></span>
                </td>
            </tr>
       
       <?php else : ?>
            <tr>
                <td colspan="3">
                    <p><?php echo JText::_('COM_ELGERGON_NO_RECORDS_FOUND_MEASUREMENTS') ?></p>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
        
   </table>
    
</div>
