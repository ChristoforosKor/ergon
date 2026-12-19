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
    <?php require 'partstechscripts.php' ?>
    <?php require 'partprojecthead.php' ?>
   
    <table  class="table" >
         <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
         ?>
        <tbody>    
                <?php if(count($this->photos) > 0) : ?>   
                <tr>
                   <td>
                        <h3><?php echo JText::_('COM_ELGERGON_PHOTOS_UCASE') ?></h3>
                   </td>
                </tr>
               
                 <?php else : ?>
                <tr>
                    <td>
                        <p><?php echo JText::_('COM_ELGERGON_NO_RECORDS_FOUND_PHOTOS') ?></p>
                    </td>
                </tr>
            <?php endif; ?>
                 <tr>
                    <td>
                        <?php
                           $idPhotoType = 117;
                           require 'partphotos.php'; 
                        ?>
                    </td>
                 </tr>
        </tbody>
   </table>   
</div>
