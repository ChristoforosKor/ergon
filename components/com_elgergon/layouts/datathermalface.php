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
    
  require 'partprojectappointmenthead.php';
  
       
    if($this->data->set1->id > 0) :
        require_once JPATH_SITE . '/components/com_elgergon/layouts/measurementsthermalface.php';
    endif; ?>
    <?php require JPATH_COMPONENT_SITE .'/layouts/datathermalcommon.php'; ?>
    <?php if($this->data->set1->id > 0) : ?> 
   
     
    <table class="info" >
         <?php 
               $htmlIndex = 0;
                require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
            ?>
        <tbody class="no-zebra xx-large-labels" > 
            
            <tr>
                  <td>
                   <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
                  </td>
               </tr>
                <tr class="success">
            <td>
                <?php echo JText::_('COM_ELGERGON_THERMAL_DRYZONE'); ?>
            </td>
            <td class="right">
                <strong>
                        <?php echo $this->data->set1->dryzone ?> m<sup>2</sup>
                </strong>
            </td>
        </tr>
        <tr class="success" >
                <td>
                    <?php echo JText::_('COM_ELGERGON_THERMAL_START_DRY_ZONE'); ?>
                </td>
                <td class="right">
                             <strong>
                                     <?php echo $this->data->set1->startdryzone?> m
                             </trong>
                    
                </td>
                
            </tr>
            <tr class="success" >
                <td>
                   <?php echo JText::_('COM_ELGERGON_RUNNING_SUPPORT'); ?>
                </td>
                <td class="right" >
                    <strong>
                        <?php echo $this->data->set1->runningSupport ?> m
                    </strong>
                   
                </td>
            </tr>
            <tr>
                  <td colspan="2">
                  <span class="elg-label" >Εικόνες Μελέτης</span>
                   <?php
                    
                    require 'partphotos_proposal.php'; 
                    ?>
                   </td>
                    
               </tr>
               <tr>
                  <td colspan="2">
                  <span class="elg-label" >
                       <?php echo JText::_('COM_ELGERGON_OPTICAL_VISUAL') ?>
                   </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->opticalArea); ?></span>
                   <?php
                    $idPhotoType = 81;
                    require 'partphotos.php'; 
                    ?>
                   </td>
                    
               </tr>
               <tr>
                   <td colspan="2">
                   <span class="elg-label" >
                       <?php echo JText::_('COM_ELGERGON_OPTICAL_THERMAL') ?>
                   </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->opticalThermal); ?></span>
                   <?php
                    $idPhotoType = 79;
                    require 'partphotos.php'; 
                    ?>
                   </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_DOMA_NEEDS_MARBLE_FILL') ?>
                    </span> 
                    <span>
                        <?php echo $this->data->set1->fillType ?>
                    </span>
                     <?php
                    $idPhotoType = 80;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_FRAME_TYPE') ?>
                    </span> <span><?php echo $this->data->set1->frameType ?></span>
                    <?php
                    $idPhotoType = 82;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_ARE_MOST_MARBLES') ?>
                    </span> <span><?php echo $this->data->set1->tfhpOption ?></span>
                    <?php
                    $idPhotoType = 82;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_BALKONY_WORKS') ?>
                    </span> 
                    <span>
                        <?php echo CommonUtils::getYesNo($this->data->set1->isBalconyWorksNeeded) ?>
                    </span>
                     <?php
                    $idPhotoType = 83;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            
           
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_SLOPE_DIRECTIONS') ?>
                    </span> <span><?php echo $this->data->set1->slopeDirection; ?></span>
                     <?php
                    $idPhotoType = 84;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
           
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_ISINFORMED') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isCustomerInformed); ?></span>
                   
                </td>
            </tr>
             <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_PAD_ABILITY') ?>
                    </span> <span><?php echo $this->data->set1->padAbility; ?></span>
                    <?php
                    $idPhotoType = 85;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_IS_FAULT_FRAME_PLACED') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isFaultFramePlaced); ?></span>
                        <?php if($this->data->set1->isFaultFramePlaced ==1): ?>
                    <div >
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_PLACEMENT_RANK') ?>
                    </span> 
                    <span><?php echo $this->data->set1->satisfactionRank; ?></span>
                    </div>
                        <?php endif; ?>
                   
                </td>
            </tr>
            
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_SIDE_PLASTER') ?>
                    </span> <span><?php echo $this->data->set1->plasterCondition; ?></span>
                        <?php if($this->data->set1->idSidePlasterCondition == 2 || $this->data->set1->idSidePlasterCondition == 3 ) : ?> 
                        <div class="subelelment>"
                            <span class="subelement elg-label" >
                                <?php echo JText::_('COM_ELGERGON_NEEDS_RIP') ?>
                            </span> 
                            <span>
                                    <?php echo $this->data->set1->isPlasteForRip; ?> m<sup>2</sup>
                            </span>
                        </div>
                       <?php endif;?>
                     <?php
                    $idPhotoType = 87;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="elg-label" >
                     <?php 
                          echo JText::_('COM_ELGERGON_THERMAL_VERTICAL_GOOD') ?>
                    </span> 
                    <span><?php echo $this->data->set1->verticalCondition; ?></span>
                    <?php if($this->data->set1->idVerticalCondition == 2 || $this->data->set1->idVerticalCondition == 3 ) : ?> 
                    <div >
                        
                         <span class="subelement elg-label" >
                            <?php echo JText::_('COM_ELGERGON_THERMAL_IS_EXTRA_INSULATION_NEEDED') ?>
                        </span> 
                        <span><?php echo $this->data->set1->isExtraInsulationNeeded; ?> m<sup>2</sup></span>
                     </div>
                    <?php endif; ?>
                    <?php
                    $idPhotoType = 88;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr> 
           
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_NEEDS_SCAFFOLDING') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->needsScaffold); ?></span>
                    <?php if($this->data->set1->needsScaffold) : ?> 
                    <div >
                    <span class="subelement elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_SCAFFOLD_METERS') ?>
                    </span> 
                    <span><?php echo $this->data->set1->scaffoldMeters; ?> m<sup>2</sup></span>
                    </div>
                    <?php endif; ?>
                     <?php
                    $idPhotoType = 89;
                    require 'partphotos.php'; 
                    ?>
                </td>
            </tr>
           
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_CUSTOMER_INFORMED') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isCustomerInformed2); ?></span>
                    
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_CUSTOMER_INFORMED_FACE') ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isCustomerInformed4); ?></span>
                    
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="elg-label" >
                        <?php echo JText::_('COM_ELGERGON_THERMAL_ROLLS_WILL_BE_PLACED');  ?>
                    </span> <span><?php echo CommonUtils::getYesNo($this->data->set1->isCustomerInformed3);  ?></span>
                    <?php if( $this->data->set1->idRollPlacementType == 0) : ?> 
                        <div>
                            <span class="subelement elg-label" >
                                 <?php echo JText::_('COM_ELGERGON_THERMAL_ROLLS_PLACED_TYPE'); ?>
                             </span>
                             <span><?php echo $this->data->set1->rollPlacementType; ?> </span>
                        </div>
                    <?php endif; ?>
                     <?php
                        $idPhotoType = 114;
                        require 'partphotos.php'; 
                    ?>
                    
                </td>
            </tr>
             <tr>   
                <td>
                    <span class="elg-label" > 
                        <?php echo JText::_('COM_ELGERGON_THERMAL_FIXATION_METHOD') ?>
                    </span> 
                    <span>
                            <?php echo $this->data->set1->fixationMethod; ?>
                    </span>
                </td>
            </tr>
             <tr>
                <td style="vertical-align:top" >
                    <table class="list">
                        <thead>
                            <tr>
                                <th style="text-align:left" >
                                    <?php echo JText::_('COM_ELGERGON_THERMAL_PAD_RANK') ?>
                                </th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td>
                                    <?php
                                    $idPhotoType = 90;
                                    require 'partphotos.php'; 
                                    ?>
                                </td>
                            </tr>
                        </tfoot>
                        <tbody>
                        <?php
                            $data = $this->data->dataPadRanks;
                            if(count($data) >0) :
                                foreach($data as $item) :?>
                        <tr>
                            <td><?php echo $item->padRank ?></td>
                        </tr>
                        <?php   endforeach; 
                                unset($item);
                            else:
                                echo '<tr><td>' . JText::_('COM_ELGERGON_NO_RECORDS_FOUND') . '</td></tr>';
                            endif;
                        ?>
                        </tbody>
                    </table>
                </td>
                <td style="vertical-align:top" >
                    <table class="list">
                        <thead>
                            <tr>
                                <th style="text-align:left" >
                                     <?php echo JText::_('COM_ELGERGON_THERMAL_FACEELEMENTS') ?>
                                </th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td>
                                    <?php
                                    $idPhotoType = 91;
                                    require 'partphotos.php'; 
                                    ?>
                                </td>
                            </tr>
                        </tfoot>
                        <tbody>
                        <?php
                            $data = $this->data->dataFaceElements;
                            if(count($data) >0) :
                                foreach($data as $item) :?>
                        <tr>
                            <td><?php echo $item->faceElement ?></td>
                        </tr>
                        <?php   endforeach; 
                                unset($item);
                            else:
                                echo '<tr><td>' . JText::_('COM_ELGERGON_NO_RECORDS_FOUND') . '</td></tr>';
                            endif;
                        ?>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td style="vertical-align:top" >
                    <table class="list">
                        <thead>
                            <tr>
                                <th style="text-align:left" >
                                     <?php echo JText::_('COM_ELGERGON_THERMAL_BUILDING_DETAILS') ?>
                                </th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td>
                                    <?php
                                    $idPhotoType = 92;
                                    require 'partphotos.php'; 
                                    ?>
                                </td>
                            </tr>
                        </tfoot>
                        <tbody>
                        <?php
                            $data = $this->data->dataBuildingDetails;
                            if(count($data) >0) :
                                foreach($data as $item) :?>
                        <tr>
                            <td><?php echo $item->buildingDetail ?></td>
                        </tr>
                        <?php   endforeach; 
                                unset($item);
                            else:
                                echo '<tr><td>' . JText::_('COM_ELGERGON_NO_RECORDS_FOUND') . '</td></tr>';
                            endif;
                        ?>
                        </tbody>
                    </table>
                </td>
                <td style="vertical-align:top" >
                    <table class="list">
                         <thead>
                            <tr>
                                <th style="text-align:left" >
                                    <?php echo JText::_('COM_ELGERGON_THERMAL_PAD_SCAFFOLDING_PROTECTION') ?>
                                </th>
                            </tr>
                        </thead>
                         <tfoot>
                            <tr>
                                <td>
                                    <?php
                                    $idPhotoType = 93;
                                    require 'partphotos.php'; 
                                    ?>
                                </td>
                            </tr>
                        </tfoot>
                        <tbody>
                        <?php
                            $data = $this->data->dataScaffoldings;
                            if(count($data) >0) :
                                foreach($data as $item) :?>
                        <tr>
                            <td><?php echo $item->scaffolding ?></td>
                        </tr>
                        <?php   endforeach; 
                                unset($item);
                            else:
                                echo '<tr><td>' . JText::_('COM_ELGERGON_NO_RECORDS_FOUND') . '</td></tr>';
                            endif;
                        ?>
                        </tbody>
                    </table>
                </td>
            </tr>
             <tr>
                <td colspan="2">
                     <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooterview.php'; ?>      
                </td>
            </tr>
             
            <?php 
        else:
            echo  '<tr><td>' . JText::_('COM_ELGERGON_NO_RECORDS_FOUND') . '</td></tr>';
        endif; 
        ?>
        </tbody>
        
   </table>
   <?php require 'partsignatures.php' ?>
    
</div>
