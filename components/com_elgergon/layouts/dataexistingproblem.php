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
     <?php require 'partstechscripts.php' ?>
    <?php require 'partprojecthead.php' ?>
    <?php require 'partprojectappointmenthead.php' ?>
    <table class="table">
        <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php'
        ?>     
        
        <tbody class="xx-large-labels" >
            <?php if($this->set1->id > 0) : ?>
            <tr>
                <td class="" colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_ACTION') ?></span>
                    <span><?php echo $this->set1->existingProblemAction; ?></span>
                </td>
            </tr>
            <?php else : ?>
            <tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_NO_RECORDS_FOUND') ?></span>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
   </table>
  
   
</div>
