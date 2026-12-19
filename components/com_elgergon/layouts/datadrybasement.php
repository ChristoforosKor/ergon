<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Dry basement html layout.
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
    if($this->data->set1->id > 0) :
        require_once JPATH_SITE . '/components/com_elgergon/layouts/measurementsdrybasement.php';
    endif; ?>
   
    <table class="table no-zebra xx-large-labels">
      <?php
           $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
            ?>
       
       <tbody> 
            <?php if($this->data->set1->id > 0) : ?>
           <tr>
               <td colspan="2">
                    <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
               </td>
           </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_INSOLATION_TYPE') ?>
                    </span> <span><?php echo $this->data->set1->insolationType; ?></span>
                    <?php if($this->data->set1->insolationType == 1|| $this->data->set1->insolationType == 3 ) : ?>
                    <div  >
                        <span class="elg-label" >
                            <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_IS_DIGGED') ?>
                        </span> 
                        <span><?php echo CommonUtils::getYesNo($this->data->set1->isDigged); ?></span>
                    </div>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
               <td colspan="2">
               <span class="elg-label" >
                    <?php echo JText::_('COM_ELGERGON_OPTICAL_VISUAL') ?>
                </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->opticalArea); ?></span>
                 <?php
                        $idPhotoType = 69;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
                       
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_IS_THERMAL') ?>
                    </span> 
                    <span><?php echo CommonUtils::getYesNo($this->data->set1->isThermalStudies); ?></span>
                    <?php if($this->data->set1->isThermalStudies ==1): ?>
                    <div >
                        <span class="elg-label"><?php echo JText::_('COM_ELGERGON_CARRIER');  ?></span>
                        <span>
                            <?php echo $this->data->set1->thermalOrganisation  ?>
                        </span>
                        <br />
                        <span class="elg-label"><?php echo JText::_('COM_ELGERGON_IS_DELIVERED_ON_COMPANY');  ?></span>
                        <span>
                            <?php echo CommonUtils::getYesNo($this->data->set1->isDelivered)  ?>
                        </span>
                    </div>
                    
                    <?php endif; ?>
                    
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_IS_DIGGED') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isDigged); ?></span>
                    <?php if($this->data->set1->isDigged):  ?>
                        <div  >
                            <span class="elg-label" >
                                <?php echo JText::_('COM_ELGERGON_DIG_DEPTH') ?>
                            </span> 
                            <span><?php echo $this->data->set1->digDepth; ?> m</span>
                            <br />
                            <span class="elg-label" >
                                <?php echo JText::_('COM_ELGERGON_NEEDS_MORE_DIG') ?>
                            </span> 
                            <span><?php echo CommonUtils::getYesNo($this->data->set1->needsMoreDig); ?></span>
                         
                            <?php if($this->data->set1->needsMoreDig == 1) :  ?> 
                                <div  >
                                    <span class="elg-label" >
                                        <?php echo JText::_('COM_ELGERGON_MORE_DIG_DEPTH') ?>
                                    </span> 
                                     <span><?php echo $this->data->set1->moreDigDepth; ?> m</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                     <?php
                        $idPhotoType = 70;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_ARE_METALS_CUT') ?>
                    </span> 
                    <span><?php echo CommonUtils::getYesNo($this->data->set1->areMetalsCut); ?></span>
                    <?php if($this->data->set1->areMetalsCut):  ?>
                        <div >
                             <span class="elg-label" >
                                <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_ARE_IN_TUBE') ?>
                            </span> 
                            <span><?php echo CommonUtils::getYesNo($this->data->set1->areInTube); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php
                        $idPhotoType = 71;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
           
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_ARE_PLASTERS') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->arePlasters); ?></span>
                   <?php
                        $idPhotoType = 72;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_IS_JOINT') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isJoint); ?></span>
                    <?php if($this->data->set1->isJoint == 1): ?>
                    <div >
                        <span class="elg-label" >
                            <?php echo JText::_('COM_ELGERGON_WHAT_DEPTH') ?>
                        </span> 
                        <span><?php echo $this->data->set1->jointDepth; ?> m</span>
                    </div>
                    <?php endif;  ?>
                     <?php
                        $idPhotoType = 73;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_IS_CONCETE_GOOD') ?>
                    </span> 
                    <span><?php echo $this->data->set1->concreteState; ?></span>
                    <?php if($this->data->set1->idConcreteState == 2):  ?>
                        <div  >
                            <span class="elg-label" >
                                <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_NORMMETERS') ?>
                            </span> 
                            <span><?php echo $this->data->set1->concreteNormMeters; ?> m</span>
                        </div>
                    <?php  endif;?>
                     <?php
                        $idPhotoType = 74;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_ARE_TUBES_TOUCH') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areTubesTouch); ?></span>
                     <?php
                        $idPhotoType = 75;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_ARE_SPECIAL_POINTS') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areSpecialPoints); ?></span>
                   <?php
                        $idPhotoType = 76;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_IS_INLADDER') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isInLadder); ?></span>
                   <?php
                        $idPhotoType = 77;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_IS_LEVEL0GOOD') ?>
                    </span> <span><?php echo $this->data->set1->areaHeightType ?></span>
                    <?php
                        $idPhotoType = 78;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
                <?php /** 
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_ARE_JOINTS') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areJoints); ?></span>
                    <p>
                        <?php echo $this->data->set1->areJointsComments ?>
                    </p>
                </td>
            </tr>
            
           
            
           
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DRY_BASEMENT_IS_WITH_BRICKS') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isWithBricks); ?></span>
                    <p>
                        <?php echo $this->data->set1->isWithBricksComments ?>
                    </p>
                </td>
            </tr>
            */ ?>
            
             <tr>
                <td colspan="2">
                     <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooterview.php'; ?>       
                </td>
            </tr>
             
            <?php else : ?>
            <tr>
                <td colspan="3">
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_NO_RECORDS_FOUND') ?></p>
                </td>
            </tr>
             <?php endif; ?>
        </tbody>
       
   </table>
    <?php require 'partsignatures.php' ?>
</div>
