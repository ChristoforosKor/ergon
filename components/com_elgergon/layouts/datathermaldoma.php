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
        require_once JPATH_SITE . '/components/com_elgergon/layouts/measurementsthermaldoma.php';
    endif; ?>
   
    <table class="table">
        <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
         ?>
       <tbody class="xx-large-labels " >    
           <?php if($this->data->set1->id > 0) : ?>
            
           
            <tr>
                <td colspan="2">
                      <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
                </td>
            </tr>
            <tr>
                   <tr>
                  <td colspan="2">
                  <span class="elg-label" >Εικόνες Μελέτης</span>
                   <?php
                    
                    require 'partphotos_proposal.php'; 
                    ?>
                   </td>
                    
               </tr>
                <td colspan="2" class="large-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_OPTICAL_VISUAL') ?>
                    </span> 
                    <span>
                        <?php echo CommonUtils::getYesNo($this->data->set1->opticalArea) ?>
                    </span>
                      <?php
                        $idPhotoType = 1;
                        
                        require 'partphotos.php'; 
                     ?>
                </td>
             </tr>
             <tr>
                <td colspan="2" class="large-labels">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_OPTICAL_THERMAL') ?>
                    </span> 
                    <span>
                        <?php echo CommonUtils::getYesNo($this->data->set1->opticalThermal); ?>
                    </span>
                     <?php
                        $idPhotoType = 2;
                        require 'partphotos.php'; 
                     ?>
                </td>
            </tr>
           
            <tr>
                <td colspan="2" class="large-labels">
                <span class="elg-label" >
                    <?php echo JText::_('COM_ELGERGON_PLACED_MOIST_METER') ?>
                </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->hasPlacesMoistMeter); ?></span>
                 <?php
                        $idPhotoType = 3;
                        require 'partphotos.php'; 
                  ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_ALREADY_THERMAL') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isAlreadyThermal); ?></span>
                      <?php
                        $idPhotoType = 4;
                        require 'partphotos.php'; 
                      ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_ALREADY_DRY') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isAlreadyDry); ?></span>
                    <br />
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_ALREADY_RIP') ?>
                    </span> 
                    <span><?php echo CommonUtils::getYesNo($this->data->set1->needsAlreadyRip); ?></span>
                    <?php
                        $idPhotoType = 6;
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
                    <span>
                        <?php 
                            if($this->data->set1->needsMechanicSupport == 1):
                                echo '( ' . $this->data->set1->mechanicSupportSize . " m )";
                            endif;
                        ?>
                    </span>
                </td>
            </tr>
             
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_ENOUGH_SLOPE') ?>
                    </span> 
                    <span><?php echo CommonUtils::getYesNo($this->data->set1->areEnoughSlopes); ?></span>
                      <?php
                        $idPhotoType = 5;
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
                        $idPhotoType = 7;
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
                        $idPhotoType = 8;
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
                        $idPhotoType = 9;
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
                        <span class="elg-label"><?php echo JText::_('COM_ELGERGON_DOMA_BUILDPERIMETRIC_HEIGHT') ?></span> 
                        <span><?php echo $this->data->set1->buildPerimetricHeight ?></span>
                        <br />
                        <span class="elg-label"><?php echo JText::_('COM_ELGERGON_DOMA_BUILDPERIMETRIC_BUILDINGMATERIAL') ?></span> 
                        <span><?php echo $this->data->set1->buildingMaterial ?></span>                       
                    <?php endif;
                        $idPhotoType = 10; 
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
                    <div>
                        <span class="elg-label"><?php echo JText::_('COM_ELGERGON_DOMA_PLASTER_METERS_LABEL'); ?> </span>
                       <span><?php echo $this->data->set1->plasterMeters; ?></span>
                    </div>
                    <?php endif; 
                        $idPhotoType = 11; 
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
                        $idPhotoType = 12; 
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_METALS_FOR_ENCLOSE') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areMetalForEnclose); ?></span>
                      <?php  
                        $idPhotoType = 13; 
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
                    <div class="subeelement">
                        <span class="elg-label">
                            <?php echo  JText::_('COM_ELGERGON_PIECES'); ?>
                        </span>
                        <span>
                            <?php echo  $this->data->set1->pillarsMeters; ?>
                        </span> 
                    </div>
                    <?php endif; 
                        $idPhotoType = 14; 
                        require 'partphotos.php'; 
                        ?>
                </td>
            </tr>
            
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_NEEDS_MARBLE_FILL') ?>
                    </span> 
                    <span><?php echo CommonUtils::getYesNo($this->data->set1->needsMarbleFill); ?></span>
                    <?php if($this->data->set1->needsMarbleFill == 1): ?>
                    <div>
                        <span class="elg-label">
                            <?php echo JText::_('COM_ELGERGON_METERS'); ?>
                        </span>
                        <span><?php echo  $this->data->set1->marbleFillMeters . ' m'; ?> </span>
                    </div>
                    <?php endif; 
                        $idPhotoType = 15; 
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
                        <span class="subelement">
                            <?php echo JText::_('COM_ELGERGON_DOMA_DOMAINSULATION'); ?>
                        </span>
                        <span>
                            <?php echo $this->data->set1->joinInsulation; ?>
                        </span>
                    </div>
                     <?php endif; ?>
                    <?php 
                        $idPhotoType = 16; 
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
                        $idPhotoType = 17; 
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
                        $idPhotoType = 18; 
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
                        $idPhotoType = 19; 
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
                        $idPhotoType = 20; 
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
                    <div >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_WATER_SUPPLY_NO') ?>
                    </span> <span><?php echo $this->data->set1->waterSupplyNo; ?></span>
                    </div>
                    <?php endif; 
                        $idPhotoType = 21; 
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_NEIGHBOUR_WATER') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isNeighborWater); ?></span>
                    <?php if($this->data->set1->isNeighborWater == 1 ): ?>
                    <div >
                        <span class="elg-label" >
                            <?php echo JText::_('COM_ELGERGON_NEIGHBOR_NAME') ?>
                        </span> <span><?php echo $this->data->set1->neighborName; ?></span>
                    </div>
                    <?php endif;
                        $idPhotoType = 22; 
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
                        $idPhotoType = 23; 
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
                        $idPhotoType = 24; 
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_CAN_TOW') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->canTow); ?></span>
                    <?php
                        $idPhotoType = 25; 
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_NEED_LICENSE') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->needsLicense); ?></span>
                    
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
                        $idPhotoType = 27; 
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <?php /**
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_LONG_DISTANCE_PHOTOS') ?>
                    </span> 
                    <span>
                        <?php echo CommonUtils::getYesNo($this->data->set1->isGenericPhotos); ?>
                    </span>
                     <?php
                        $idPhotoType = 28; 
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            **/ ?>
            
            
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_DOMAHEIGHT') ?>
                    </span> <span><?php echo $this->data->set1->domaHeight; ?> m</span>
                </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_HOW_MEMBRANE_LIFT') ?>
                    </span> <span><?php echo $this->data->set1->mediaLift; ?></span>
                     <?php
                        $idPhotoType = 29; 
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
                   
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_MARBLELADDERS') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areMarbleLadders); ?></span>
                    <?php
                        $idPhotoType = 30; 
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
       </tbody>
       <tbody class="no-zebra" >
            <tr>
                <td colspan="2">
                    <h3><?php echo JText::_('COM_ELGERGON_DRY_SPECIAL_CARE') ;?></h3>
                </td>
            </tr>
            <tr>
                <td class="medium-labels">
                    <span class="elg-label " >
                        <?php echo JText::_('COM_ELGERGON_DOMA_MARBLE_JOINTS') ?>
                    </span> <span><?php echo $this->data->set1->buildingJoints; ?></span>
                </td>
                <td class="medium-labels">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_SOLAR_BOILER') ?>
                    </span> <span><?php echo $this->data->set1->solarBoiler; ?></span>
                </td>
            </tr>
            <tr>
                <td  class="medium-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_AIR_DUCT') ?>
                    </span> <span><?php echo $this->data->set1->airDuct; ?></span>
                </td>
                <td  class="medium-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_PILLAR') ?>
                    </span> <span><?php echo $this->data->set1->pillar; ?></span>
                </td>
            </tr>
             <tr>
                <td  class="medium-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_CLIMATISTIC') ?>
                    </span> <span><?php echo $this->data->set1->climatistic; ?></span>
                </td>
                <td class="medium-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_ANTENNA') ?>
                    </span> <span><?php echo $this->data->set1->antenna; ?></span>
                </td>
            </tr>
            <tr>
                <td class="medium-labels">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_BAD_PLASTER') ?>
                    </span> <span><?php echo $this->data->set1->badplaster; ?></span>
                </td>
                <td class="medium-labels">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_PHOTOVOLTAIC') ?>
                    </span> <span><?php echo $this->data->set1->photovoltaic; ?></span>
                </td>
            </tr>
            <tr>
                <td class="medium-labels">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_ROUGH_PLASTER') ?>
                    </span> <span><?php echo $this->data->set1->badplaster; ?></span>
                </td>
                <td class="medium-labels">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_CHIMNEY') ?>
                    </span> <span><?php echo $this->data->set1->chimney; ?></span>
                </td>
            </tr>
                    
            <tr>
                <td class="medium-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_METAL') ?>
                    </span> <span><?php echo $this->data->set1->metalbars; ?></span>
                </td>
                 <td class="medium-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_CABLE') ?>
                    </span> <span><?php echo $this->data->set1->cables; ?></span>
                </td>
            </tr>
            <tr>
               
                <td class="medium-labels">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_WEB') ?>
                    </span> <span><?php echo $this->data->set1->web; ?></span>
                </td>
                <td></td>
            </tr>
            <tr>
                <td colspan="2">
                     <?php
                        $idPhotoType = 31; 
                        require 'partphotos.php'; 
                    ?>
                    
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <h3><?php echo  JText::_('COM_ELGERGON_SPECIAL_ENERGY_DATA'); ?></h3>
                </td>
            </tr>
            
             <tr >
                <td class="large-labels" >
                    <span class="elg-label " >
                        <?php echo JText::_('COM_ELGERGON_OIL_PER_YEAR') ?>
                    </span> <span><?php echo $this->data->set1->oilPerYear; ?></span>
                </td>
                <td class="large-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_ELECTRICITY_PER_YEAR') ?>
                    </span> <span><?php echo $this->data->set1->electricityPerYear; ?></span>
                </td>
            </tr>
            <tr>
                <td class="large-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_TOTAL_FRAME_NUMBER') ?>
                    </span> <span><?php echo $this->data->set1->totalFrameNumber; ?></span>
                </td>
                <td class="large-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_TOTAL_FRAME_AREA') ?>
                    </span> <span><?php echo $this->data->set1->totalFrameArea; ?></span>
                </td>
            </tr>
            <tr>
                <td class="large-labels" >
                    <span class="elg-label " >
                        <?php echo JText::_('COM_ELGERGON_ARE_FRAME_RECENT') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->areFramesRecent); ?></span>
                </td>
                <td class="large-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FRAME_TYPE') ?>
                    </span> <span><?php echo $this->data->set1->frameType; ?></span>
                </td>
            </tr>
            <tr>
                <td class="large-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_GLASS_TYPE') ?>
                    </span> <span><?php echo $this->data->set1->glassType; ?></span>
                </td>
                <td class="large-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_IS_SOLAR_BOILER') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isSolarBoiler); ?></span>
                </td>
            </tr>
            <tr>
                <td class="large-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_BURNER_POWER') ?>
                    </span> <span><?php echo number_format($this->data->set1->burnerPower, 1); ?></span>
                </td>
            </tr>
             <tr>
                <td colspan="2" class="large-labels" >
                        <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooterview.php'; ?>                    
                </td>
            </tr>
           
            <?php else : ?>
            <tr>
                <td colspan="2">
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_NO_RECORDS_FOUND') ?></p>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
       
   </table>
    
        <div class="clear-fix">&nbsp;</div>
         <?php require 'partsignatures.php' ?>
        <?php 
            //$htmlIndex = 1;
           // require JPATH_COMPONENT_SITE .'/libraries/joomla/html/actionbuttons.php' 
        ?>
  
</div>


