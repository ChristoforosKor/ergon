<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Data gutter layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<div class="elg">
     <?php require 'partstechscripts.php' ;
    require 'partprojecthead.php';
    require 'partprojectappointmenthead.php' ;
       
    ?>
   
    <table class="table">
        <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php'
        ?>     
    
        <tbody class="xx-large-labels" >
            <tr>
                <th><?php echo jText::_('COM_ELGERGON_ASSOCIATED_PROJECT'); ?></th><td><?php echo ( isset( $this -> set1['idProjectAssociation'] ) ? $this -> set1['idProjectAssociation'] : '' ); ?></td>
            </tr>
            
           
            
           
      
             <tr>
                <td colspan="2">
                    <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooterview.php'; ?>               
                </td>
            </tr>
           
        
          
        </tbody>
   </table>
   
   
</div>
