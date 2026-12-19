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
    require 'partprojecthead.php' ;
     require 'partprojectappointmenthead.php';
  
       
    if($this->data->set1->id > 0) :
        require_once JPATH_SITE . '/components/com_elgergon/layouts/measurementsdryasphaltic.php';
    endif; ?>
    <?php if($this->data->set1->id > 0) : ?>
   
    <table>
         <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
         ?>
        <tbody class="xx-large-labels">
            <tr>
               <td colspan="2" >
                    <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
               </td>
           </tr>
            <tr>
                <td colspan="2" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_OPTICAL_VISUAL') ?>
                    </span> 
                    <span>
                        <?php echo CommonUtils::getYesNo($this->data->set1->opticalArea) ?>
                </span>
                     <?php
                        $idPhotoType = 32;
                        require 'partphotos.php'; 
                     ?>
                </td>
             </tr>
             <tr>
                <td colspan="2"  class="large-labels"  >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_OPTICAL_THERMAL') ?>
                    </span> 
                    <span>
                        <?php echo CommonUtils::getYesNo($this->data->set1->opticalThermal); ?>
                    </span>
                      <?php
                        $idPhotoType = 33;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td colspan="2"  class="large-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_PLACED_MOIST_METER') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->hasPlacesMoistMeter); ?></span>
                    <?php
                        $idPhotoType = 34;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="large-labels">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_ALREADY_DRY') ?>
                    </span> 
                    <span><?php echo CommonUtils::getYesNo($this->data->set1->isAlreadyDry); ?></span>
                    <?php if($this->data->set1->isAlreadyDry == 1) : ?>
                    <br />
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_ALREADY_RIP') ?>
                    </span> 
                    <span><?php echo CommonUtils::getYesNo($this->data->set1->needsAlreadyRip); ?></span>
                    <?php endif; ?>
                    <?php
                        $idPhotoType = 35;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_NEEDA_MECHANICAL_SUPPORT') ?>
                    </span> 
                    <span>
                        <?php echo CommonUtils::getYesNo($this->data->set1->needsMechanicSupport); ?> 
                    </span>
                    <?php if($this->data->set1->needsMechanicSupport == 1): ?>
                    <div >
                        <span class="elg-label"><?php echo JText::_('COM_ELGERGON_METERS'); ?></span>
                        <span><?php echo  $this->data->set1->mechanicSupportSize; ?> m</span>
                    </div>
                    <?php endif;?>
                     <?php
                        $idPhotoType = 36;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_ENOUGH_SLOPE') ?>
                    </span> 
                    <span><?php echo CommonUtils::getYesNo($this->data->set1->areEnoughSlopes); ?></span>
                       <?php
                        $idPhotoType = 37;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_IS_MOISTURE') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isMoisture); ?></span>
                    <?php
                        $idPhotoType = 38;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_ARE_GUTTER_ENOUGH') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areGuttersEnough); ?></span>
                     <table>
                            <tr>
                                <td><?php echo JText::_('COM_ELGERGON_GUTTER_TYPE_1'); ?></td>
                                    <td><?php echo CommonUtils::getYesNo($this->data->set1->gutterType1); ?></td>
                                    <td><?php echo $this->data->set1->gutterPC1; ?></td>
                                    <td><?php echo $this->data->set1->f1; ?></td>
                            </tr>
                            <tr>
                                    <td><?php echo JText::_('COM_ELGERGON_GUTTER_TYPE_2'); ?></td>
                                    <td><?php echo CommonUtils::getYesNo($this->data->set1->gutterType2); ?></td>
                                    <td><?php echo $this->data->set1->gutterPC2; ?></td>
                                    <td><?php echo $this->data->set1->f2; ?></td>
                            </tr>
                            <tr>
                                    <td><?php echo JText::_('COM_ELGERGON_GUTTER_TYPE_3'); ?></td>
                                    <td><?php echo CommonUtils::getYesNo($this->data->set1->gutterType3); ?></td>
                                    <td><?php echo $this->data->set1->gutterPC3; ?></td>
                                    <td><?php echo $this->data->set1->f3; ?></td>
                            </tr>
                    </table>
                    <?php
                        $idPhotoType = 39;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_NEADS_LEADS') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->needsLeads); ?></span>
                     <?php
                        $idPhotoType = 40;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_BUILD_PERIMETRIC') ?>
                    </span> 
                    <span><?php echo CommonUtils::getYesNo($this->data->set1->needsBuildPerimetric); ?></span>
                    <?php if($this->data->set1->needsBuildPerimetric): ?>
                    <div  >
                        <span class="elg-label"><?php echo JText::_('COM_ELGERGON_DOMA_BUILDPERIMETRIC_HEIGHT') ?> </span> 
                        <span><?php echo $this->data->set1->buildPerimetricHeight ?> m</span>
                        <br />
                        <span class="elg-label"><?php echo JText::_('COM_ELGERGON_DOMA_BUILDPERIMETRIC_BUILDINGMATERIAL') ?></span> 
                        <span><?php echo $this->data->set1->buildingMaterial ?></span>                       
                    </div>
                    <?php endif; ?>
                    <?php
                        $idPhotoType = 41;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
           <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_NEEDS_PLASTER') ?>
                    </span> 
                    <span><?php echo CommonUtils::getYesNo($this->data->set1->needsPlaster); ?></span>
                    <?php if($this->data->set1->needsPlaster == 1):  ?>
                    <div >
                        <span class="elg-label"><?php echo JText::_('COM_ELGERGON_METERS') ?></span>
                        <span><?php echo $this->data->set1->plasterMeters; ?> m</span>
                    </div>
                    <?php endif; ?>
                     <?php
                        $idPhotoType = 42;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_METALS_FOR_CUT') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areMetalsForCut); ?></span>
                    <?php
                        $idPhotoType = 43;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
           
           
               <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_ARE_PILLARS') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->arePillars); ?></span>
                    <?php if($this->data->set1->arePillars ==1): ?>
                    <div >
                        <span class="elg-label">
                            <?php echo JText::_('COM_ELGERGON_PIECES'); ?>
                        </span>
                        <span>
                            <?php echo $this->data->set1->pillarsMeters ; ?>
                        </span> 
                    </div>
                    <?php endif; ?>
                      <?php
                        $idPhotoType = 46;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            
              <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_NEEDS_MARBLE_FILL') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->needsMarbleFill); ?></span>
                    <?php if($this->data->set1->needsMarbleFill == 1): ?>
                    <div  > 
                        <span class="elg-element">
                                <?php echo JText::_('COM_ELGERGON_DOMA_MARBLE_FILL_METERS'); ?>
                        </span>
                        <span>
                            <?php  $this->data->set1->marbleFillMeters ; ?> 
                        </span>
                    </div>
                    <?php endif; ?>
                       <?php
                        $idPhotoType = 47;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_ARE_SIDE_BUILDINGS') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areSideBuildings); ?></span>
                    <?php if($this->data->set1->areSideBuildings == 1): ?>
                    <div >
                        <span class="elg-label"><?php echo JText::_('COM_ELGERGON_DOMA_DOMAINSULATION') ?></span>
                        <span>
                            <?php echo $this->data->set1->joinInsulation ; ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    <?php
                        $idPhotoType = 48;
                        require 'partphotos.php'; 
                    ?>
               </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_ARE_OBSTACLES') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areObstacles); ?></span>
                   <?php
                        $idPhotoType = 44;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_OBSTACLE_INSULATION') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areObstaclesInsulation); ?></span>
                    <?php
                        $idPhotoType = 45;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
           
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_ARE_EPOXIC') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areEpoxic); ?></span>
                    <?php
                        $idPhotoType = 49;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_ARE_CABLES') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areCables); ?></span>
                     <?php
                        $idPhotoType = 50;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_ISWATER') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isWater); ?></span>
                    <?php if($this->data->set1->isWater == 1 ): ?>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_WATER_SUPPLY_NO') ?>
                    </span> <span><?php echo $this->data->set1->waterSupplyNo; ?></span>
                    <?php endif; ?>
                    <?php
                        $idPhotoType = 51;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
               <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_NEIGHBOUR_WATER') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isNeighborWater); ?></span>
                    <?php if($this->data->set1->isNeighborWater == 1 ): ?>
                    <br />
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_NEIGHBOR_NAME') ?>
                    </span> <span><?php echo $this->data->set1->neighborName; ?></span>
                    <?php endif; ?>
                     <?php
                        $idPhotoType = 52;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_CAN_WASH') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->canWash); ?></span>
                    <?php
                        $idPhotoType = 53;
                        require 'partphotos.php'; 
                    ?>
                   
                </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_IS_CURRENT') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isCurrent); ?></span>
                     <?php
                        $idPhotoType = 54;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_IS_PHOTOVOLT_PREDICTION') ?>
                    </span> 
                    <span>
                        <?php echo CommonUtils::getYesNo($this->data->set1->isPhotoVoltPrediction); ?>
                    </span>
                     <?php
                        $idPhotoType = 55;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_DOMAHEIGHT') ?>
                    </span> <span><?php echo $this->data->set1->domaHeight; ?></span>
                </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_HOW_MEMBRANE_LIFT') ?>
                    </span> <span><?php echo $this->data->set1->mediaLift; ?></span>
                    <?php
                        $idPhotoType = 56;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_LONG_DISTANCE_PHOTOS') ?>
                    </span> 
                    <span>
                        <?php echo CommonUtils::getYesNo($this->data->set1->isGenericPhotos); ?>
                    </span>
                    <?php
                        $idPhotoType = 57;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
             
           <tr>
               <td colspan="2" >
                <h3><?php echo JText::_('COM_ELGERGON_DRY_SPECIAL_CARE') ;?></h3>
               </td>
           </tr>
            <tr>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_MARBLE_JOINTS') ?>
                    </span> <span><?php echo $this->data->set1->buildingJoints; ?></span>
                </td>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_SOLAR_BOILER') ?>
                    </span> <span><?php echo $this->data->set1->solarBoiler; ?></span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_AIR_DUCT') ?>
                    </span> <span><?php echo $this->data->set1->airDuct; ?></span>
                </td>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_PILLAR') ?>
                    </span> <span><?php echo $this->data->set1->pillar; ?></span>
                </td>
            </tr>
             <tr>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_CLIMATISTIC') ?>
                    </span> <span><?php echo $this->data->set1->climatistic; ?></span>
                </td>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_ANTENNA') ?>
                    </span> <span><?php echo $this->data->set1->antenna; ?></span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_BAD_PLASTER') ?>
                    </span> <span><?php echo $this->data->set1->badplaster; ?></span>
                </td>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_PHOTOVOLTAIC') ?>
                    </span> <span><?php echo $this->data->set1->photovoltaic; ?></span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_CHIMNEY') ?>
                    </span> <span><?php echo $this->data->set1->chimney; ?></span>
                </td>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_METAL') ?>
                    </span> <span><?php echo $this->data->set1->metalbars; ?></span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_CABLE') ?>
                    </span> <span><?php echo $this->data->set1->cables; ?></span>
                </td>
                <td>
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_WEB') ?>
                    </span> <span><?php echo $this->data->set1->web; ?></span>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                     <?php
                        $idPhotoType = 58;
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
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_NO_RECORDS_FOUND') ?></p>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
        
   </table>
    <?php require 'partsignatures.php' ?>
</div>
