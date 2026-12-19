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
       
    if($this->data->set1->id > 0) :
        require_once JPATH_SITE . '/components/com_elgergon/layouts/measurementsgutter.php';
    endif; ?>
   
    <table class="table">
        <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php'
        ?>     
        
        <tbody class="xx-large-labels" >
             <?php if($this->set1->id > 0) : ?>
            
           
            <tr>
                <td class="" colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_OPTICAL_VISUAL') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->opticalArea) ?></span>
                     <?php
                        $idPhotoType = 104;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td class="" colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_NEEDS_SCAFFOLDING') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->needsScaffolding) ?></span>
                    <?php if($this->set1->needsScaffolding == 1): ?>
                    <div >
                        <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_REPORT_SCAFOLDING_SIZE') ?></span>
                        <span><?php echo $this->set1->scaffoldingSize ?></span>
                    </div>
                    <?php endif; ?>
                     <?php
                        $idPhotoType = 105;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td class="" colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_GUTTER_NEEDS_DOWNLOAD_PIECES') ?></span>
                    <span><?php  CommonUtils::getYesNo($this->set1->needsDownloads) ?></span>
                    <?php if($this->set1->needsDownloads ==1): ?>
                    <div >
                        <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_GUTTER_DOWNLOAD_PIECES') ?></span>
                        <span><?php echo $this->set1->downloadPieces ?></span>
                        <br />
                        <span class="elg-label " ><?php echo JText::_('COM_ELGERGON_GUTTER_DOWNLOAD_METERS') ?></span>
                        <span><?php echo $this->set1->downloadMeters ?></span>
                    </div>
                   <?php endif; ?>
                     <?php
                        $idPhotoType = 106;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_GUTTER_NEEDS_OLD_RIP') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->needsOldRip) ?></span>
                        <?php if($this->set1->needsOldRip == 1): ?>
                            <div >
                                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_GUTTER_BRACE') ?></span>
                                    <span><?php echo $this->set1->brace ?></span>
                            </div>
                        <?php endif;  ?>
                        <?php
                            $idPhotoType = 107;
                            require 'partphotos.php'; 
                        ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_GUTTER_ARE_TILES_GOOD') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->areTilesGood) ?></span>
                     <?php
                            $idPhotoType = 108;
                            require 'partphotos.php'; 
                        ?>
                </td>
             </tr>
              <tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_GUTTER_IS_SLOPE_ENOUGH') ?></span>
                    <span><?php echo $this->set1->slopeRank; ?></span>
                     <?php
                            $idPhotoType = 109;
                            require 'partphotos.php'; 
                        ?>
                </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_GUTTER_DERE_WATERS') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->areDereWaters); ?></span>
                     <?php 
                        if($this->set1->areExistingObstacles): ?>  
                             <div>
                                  
                                    <span><?php echo $this->set1->dereOption ?></span>
                            </div>
                        <?php endif;  ?>
                        
                     <?php
                            $idPhotoType = 116;
                            require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_GUTTER_FUTURE_PROBLEMS') ?></span>
                    <span><?php echo $this->set1->gutterFutureProblem ?></span>
                    <?php
                            $idPhotoType = 110;
                            require 'partphotos.php'; 
                        ?>
                </td>
             </tr><tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_GUTTER_OBSTACLE') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->areExistingObstacles) ?></span>
                    <?php 
                        if($this->set1->areExistingObstacles):  
                            $dataObstacles = $this->state->get('data')->dataObstacles;
                        ?>
                    <div >
                        <ul>

                                <?php foreach ($dataObstacles as $item):?>
                                <li><?php echo $item->gutterObstacle;  ?></li>
                                <?php endforeach;
                                unset($item);  ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                     <?php
                            $idPhotoType = 111;
                            require 'partphotos.php'; 
                    ?>
                </td>
             </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_GUTTER_MEMBRANE_IN_GUTTER') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->isMembraneInGutter) ?></span>
                    <?php
                            $idPhotoType = 112;
                            require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
             <tr>
                <td colspan="2">
                    <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooterview.php'; ?>               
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
   <?php require 'partsignatures.php' ?>
   
</div>
