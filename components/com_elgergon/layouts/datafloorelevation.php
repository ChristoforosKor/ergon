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
        require_once JPATH_SITE . '/components/com_elgergon/layouts/measurementsfloorelevation.php';
    endif; ?>
       <?php require JPATH_COMPONENT_SITE .'/layouts/datathermalcommon.php'; ?>
    <hr />
    <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
    <table class="table xx-large-labels">
        <?php
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
            ?>
       <tbody>   
             <?php if($this->data->set1->id > 0) : ?>
            <tr>
                <td colspan="2" class="x-large-labels" >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_ANTI_VIBRA_MEMBRANE') ?>
                    </span> <span><?php echo  number_format($sp + $spi, 2, ",", ".");/**$this->data->set1->antiVibrationMebrane**/ ?></span>
            </tr>
            <tr>
               <td colspan="2"  class="x-large-labels" >
               <span class="elg-label" >
                    <?php echo JText::_('COM_ELGERGON_OPTICAL_VISUAL') ?>
                </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->opticalArea); ?></span>
                <?php
                    $idPhotoType = 59;
                    require 'partphotos.php'; 
                ?>
                </td>
            </tr>
            <tr>
                <td colspan="2"  class="x-large-labels" >
                <span class="elg-label" >
                    <?php echo JText::_('COM_ELGERGON_OPTICAL_HYDRAULIC') ?>
                </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->opticalHydraulic); ?></span>
                <?php
                    $idPhotoType = 60;
                    require 'partphotos.php'; 
                ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_PIPE_DIG') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->pipeDig); ?></span>
                    <?php
                        $idPhotoType = 61;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_BALCONY_SLOPE') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isBalconySlopeEnough); ?></span>
                     <?php
                        $idPhotoType = 62;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_TILE_CLEAN') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isTileClean); ?></span>
                    <?php
                        $idPhotoType = 63;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_CURRENT_WATER') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isCurrentWater); ?></span>
                        <?php if($this->data->set1->isCurrentWater): ?>
                        <div >
                            <span class="elg-label" >
                                <?php echo JText::_('COM_ELGERGON_WATER_SUPPLY_NO') ?>
                            </span> <span><?php echo number_format($this->data->set1->waterSupplyNo,0); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php
                        $idPhotoType = 64;
                        require 'partphotos.php'; 
                        ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_NEIGHBOUR_WATER') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->canNeighbourWater); ?></span>
                    <?php if($this->data->set1->canNeighbourWater ) : ?>
                    <div >
                        <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_NEIGHBOR_NAME') ?>
                        </span> 
                        <span><?php $this->data->set1->neighbourWater; ?></span>
                    </div>
                    <?php endif; ?>
                    <?php
                        $idPhotoType = 65;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_CAN_PRESS_WASH') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->canPressWashed); ?></span>
                     <?php
                        $idPhotoType = 66;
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
                        $idPhotoType = 67;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_NEED_LICENSE') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->needLicenseCloseRoad); ?></span>
                    <?php
                        $idPhotoType = 68;
                        require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FLOOR_ELEVATION_INFORM_MARBLE') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isInformCoverMarble); ?></span>
                    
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
