<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Measurements gutter layout.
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
                    <div class="col3d">
                    
                            <table class="table table-bordered" >
                                   <caption class="text-info" ><?php echo JText::_('COM_ELGERGON_GUTTER_LENGTH') ?></caption>
                                    <?php 
                                        $dh = $this->state->get('measurements');
                                        require 'hypsometriesi.php' 
                                    ?>
                                    <tfoot>
                                        <tr  class="success" style="font-weight:bold">
                                            <td>
                                                <?php  echo  JText::_('COM_ELGERGON_GRATE_METERS') . ': '; ?>
                                            </td>
                                            <td class="right" >
                                                <?php  $sa = $sh ; echo number_format( $sa, 2, ",", ".") . ' m' ;?>
                                            </td>
                                        </tr>
                                    </tfoot>
                               </table>
                      
                    </div>
                    <div class="col3d">                   
                             <table class="table table-bordered" >
                                   <caption class="text-info"><?php echo JText::_('COM_ELGERGON_GUTTER_DOWNLOAD_METERS') ?></caption>
                                    <?php 
                                        $dh = $this->state->get('downloadMeters');
                                        require 'hypsometriesi.php' 
                                    ?>
                                    <tfoot>
                                        <tr  class="success" style="font-weight:bold" >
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
                    <div class="col3d" >
                    
                            <table class="table table-bordered" >
                                   <caption class="text-info"><?php echo JText::_('COM_ELGERGON_GUTTER_CORNERS') ?></caption>
                                    <?php 
                                        $dh = $this->state->get('corners');
                                        require 'hypsometriesi.php' 
                                    ?>
                                    <tfoot>
                                        <tr  class="success" style="font-weight:bold" >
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
    </table>
    <table class="table">
            <tr>
                <td>
                    <div class="col3d">
                            <table class="table table-bordered" >
                                   <caption class="text-info"><?php echo JText::_('COM_ELGERGON_GUTTER_CORNERS45') ?></caption>
                                    <?php 
                                        $dh = $this->state->get('corners45');
                                        require 'hypsometriesi.php' 
                                    ?>
                                    <tfoot>
                                        <tr  class="success" style="font-weight:bold" >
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
            