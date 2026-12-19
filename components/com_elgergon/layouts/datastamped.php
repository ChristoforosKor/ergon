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
     <?php require 'partstechscripts.php';
     require 'partprojecthead.php';
     require 'partprojectappointmenthead.php';
     require JPATH_COMPONENT_SITE .'/layouts/datathermalcommon.php';
     if($this->data->set1->id > 0) :
        require_once JPATH_SITE . '/components/com_elgergon/layouts/measurementsstamped.php';
    endif; ?>
     
    <table class="table">
        <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php'
        ?>     
        
        <tbody class="no-zebra xx-large-labels" >
            <?php if($this->set1->id > 0) : ?>
           
            
            
               
                <td>
                    <span class="elg-label text-info" ><?php echo JText::_('COM_ELGERGON_TOTAL_PROJECT_VOLUME') ?></span>
                </td>
                <td class="text-info right">
                    <span><?php echo   number_format(($meanL * $sa) , 2, ",", ".") . ' m<sup>3</sup>' ?></span>
                </td>
            </tr>
           
            <tr>
                 <td>
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_OPTICAL_VISUAL') ?></span>
                
                    <span><?php echo CommonUtils::getYesNo($this->set1->opticalArea) ?></span>
                     <?php
                    $idPhotoType = 94;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
           
            <tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_MADE_FROM_US') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->madeFromUs) ?></span>
                        <?php if($this->set1->madeFromUs == 0): ?>
                            <div>
                                <span  class="elg-label">
                                    <?php echo  JText::_('COM_ELGERGON_EXTERNAL_PARTNER'); ?>
                                </span>
                                <span>
                                    <?php echo  $this->set1->externalPartner; ?>
                                </span>
                            </div>
                        <?php endif; ?>
                </td>
            </tr>
            
             <tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_FLOOR_TYPE') ?></span>
                    <span><?php echo $this->set1->floorType ?></span>
                     <?php
                    $idPhotoType = 95;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPES_WITHPRESS') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->isWithPress) ?></span>
                    
                </td>
            </tr>
            
             <tr>
                <td  colspan="2" >
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_NEEDS_STRAIGHT') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->needsStraight) ?></span>
                   <?php
                    $idPhotoType = 96;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
             <tr>
                <td  colspan="2" >
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_CONCRETE_NEEDS_STRAIGHT') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->isNeedConcreteStraight) ?></span>
                    <?php
                    $idPhotoType = 97;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
            <tr>
                <td colspan="2" >
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STUMPED_NOT_OVER_6') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->concreteNotOver6) ?></span>
                   <?php
                    $idPhotoType = 98;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
            <tr>
                <td colspan="2" >
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_NOT_OVER_10') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->concreteNotOver10) ?></span>
                    <?php
                    $idPhotoType = 99;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td  colspan="2" >
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_SIDE_MOISTURE') ?></span>
                    <span><?php echo $this->set1->concreteSideMoisture ?></span>
                    <?php
                    $idPhotoType = 100;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
           
          
            <tr>
                <td  colspan="2" >
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_OBSTACLES_TO_CUT') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->areObstaclesToCut) ?></span>
                    <?php
                    $idPhotoType = 101;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
            <tr>
                <td  colspan="2" >
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_DOOR_OBSTACLE') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->doorObstacle) ?></span>
                        <?php if ($this->set1->doorObstacle == 1):?>
                    <div>
                            <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_INFORM_FOR_DOOR') ?></span>
                            <span><?php echo CommonUtils::getYesNo($this->set1->isCustomerInformed); ?></span>
                    </div>
                    <?php endif; ?>
                      <?php
                    $idPhotoType = 102;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
            
            
            <tr>
                <td  colspan="2" >
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_NAYLON_COVER') ?></span>
                    <span><?php echo CommonUtils::getYesNo($this->set1->naylonCover); ?></span>
                        <?php if($this->set1->naylonCover == 1): ?>
                            <div>
                                <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STAMPED_NAYLON_COVER_INFORMED') ?></span>
                                <span><?php echo CommonUtils::getYesNo($this->set1->isNaylonCoverInformed); ?></span>
                            </div>
                       <?php endif; ?>
                     <?php
                    $idPhotoType = 103;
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
                <td colspan="3">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_NO_RECORDS_FOUND') ?></span>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
   </table>
   <?php require 'partsignatures.php' ?>
</div>
