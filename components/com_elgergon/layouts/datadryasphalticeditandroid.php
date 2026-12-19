<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Data dry asphaltic edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
 $doc = JFactory::getDocument();
 $doc->addStyleSheet('media/com_elgergon/bigallery/css/blueimp-gallery.min.css');
 require 'partstechscriptsandroid.php'
?>
  
<div class="elg">
     <?php require 'partprojectheadandroid.php' ?>
   
    <form method="post" action="<?php echo $this->formsActions['datadryasphaltic'] ?>" id="adminForm">
        <div class="form">
             <div class="elg-sections c3" >
                <h3><?php echo JText::_('COM_ELGERGON_MEASURES') ?></h3>
                <div class="formelm cols">
                    <div class="col suffix">
                        <?php echo  $this->forms['datadryasphaltic']->getLabel('idProject') . $this->forms['datadryasphaltic']->getInput('idProject') ?>
                    </div>
                </div>
                <div class="formelm cols">
                    <div class="col suffix">
                       <?php echo  $this->forms['datadryasphaltic']->getLabel('measuremetnshypsometries') . $this->forms['datadryasphaltic']->getInput('measuremetnshypsometries') ?>
                    </div>
                    <div class="col suffix">
                       <?php echo  $this->forms['datadryasphaltic']->getLabel('mesuremetnsdryHeight') . $this->forms['datadryasphaltic']->getInput('mesuremetnsdryHeight') ?>
                    </div>
                </div>
                <div class="formelm cols">
                    <div class="col suffix">
                       <?php echo  $this->forms['datadryasphaltic']->getLabel('measurementsarea') . $this->forms['datadryasphaltic']->getInput('measurementsarea') ?>
                    </div>
                    <div class="col suffix">
                       <?php echo  $this->forms['datadryasphaltic']->getLabel('measurementsPerimeter') . $this->forms['datadryasphaltic']->getInput('measurementsPerimeter') ?>
                    </div>
                </div>
                
				<h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>

				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('opticalArea') . $this->forms['datadryasphaltic']->getInput('opticalArea') ?>
                                     <?php
                                        $idPhotoType = 32;
                                        require 'partphotosandroid.php'; 
                                     ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('opticalThermal') . $this->forms['datadryasphaltic']->getInput('opticalThermal') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('hasPlacesMoistMeter') . $this->forms['datadryasphaltic']->getInput('hasPlacesMoistMeter') ?>
				</div>
				<div class="formelm">
                                    <?php echo $this->forms['datadryasphaltic']->getLabel('isAlreadyDry') . $this->forms['datadryasphaltic']->getInput('isAlreadyDry') ?>
                                    <div class="subelement" id="needsAlreadyRipHolder">
					<?php echo $this->forms['datadryasphaltic']->getLabel('needsAlreadyRip') . $this->forms['datadryasphaltic']->getInput('needsAlreadyRip') ?>
                                    </div>    
                                </div>
				
				<div class="formelm">
                                    <?php echo $this->forms['datadryasphaltic']->getLabel('needsMechanicSupport') . $this->forms['datadryasphaltic']->getInput('needsMechanicSupport') ?>
                                    <div class="subelement" id="mechanicSupportSizeHolder">
                                        <?php echo $this->forms['datadryasphaltic']->getInput('mechanicSupportSize') . $this->forms['datadryasphaltic']->getLabel('mechanicSupportSize') ?>
                                    </div>
                                </div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('areEnoughSlopes') . $this->forms['datadryasphaltic']->getInput('areEnoughSlopes') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('isMoisture') . $this->forms['datadryasphaltic']->getInput('isMoisture') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('areGuttersEnough') . $this->forms['datadryasphaltic']->getInput('areGuttersEnough') ?>
				</div>
				<div class="formelm small-dropdowns">
					<table>
						<tr>
							<td><?php echo $this->forms['datadryasphaltic']->getLabel('gutterType1') ?></td>
							<td><?php echo $this->forms['datadryasphaltic']->getInput('gutterType1') ?></td>
							<td><?php echo $this->forms['datadryasphaltic']->getInput('gutterPC1') ?></td>
							<td><?php echo $this->forms['datadryasphaltic']->getInput('gutterF1') ?></td>
						</tr>
						<tr>
							<td><?php echo $this->forms['datadryasphaltic']->getLabel('gutterType2') ?></td>
							<td><?php echo $this->forms['datadryasphaltic']->getInput('gutterType2') ?></td>
							<td><?php echo $this->forms['datadryasphaltic']->getInput('gutterPC2') ?></td>
							<td><?php echo $this->forms['datadryasphaltic']->getInput('gutterF2') ?></td>
						</tr>
						<tr>
							<td><?php echo $this->forms['datadryasphaltic']->getLabel('gutterType3') ?></td>
							<td><?php echo $this->forms['datadryasphaltic']->getInput('gutterType3') ?></td>
							<td><?php echo $this->forms['datadryasphaltic']->getInput('gutterPC3') ?></td>
							<td><?php echo $this->forms['datadryasphaltic']->getInput('gutterF3') ?></td>
						</tr>
					</table>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('needsLeads') . $this->forms['datadryasphaltic']->getInput('needsLeads') ?>
				</div>
				<div class="formelm">
                                    <?php echo $this->forms['datadryasphaltic']->getLabel('needsBuildPerimetric') . $this->forms['datadryasphaltic']->getInput('needsBuildPerimetric') ?>
                                    <div class="subelement" id="perimetricHeightHolder">
                                        <?php echo $this->forms['datadryasphaltic']->getLabel('buildPerimetricHeight') . $this->forms['datadryasphaltic']->getInput('buildPerimetricHeight') ?>
                                        <?php echo $this->forms['datadryasphaltic']->getLabel('idBuildPerimetricMaterial') . $this->forms['datadryasphaltic']->getInput('idBuildPerimetricMaterial') ?>
                                        <div class="subelement" id="buildMaterialOtherHolder">
                                            <?php echo $this->forms['datadryasphaltic']->getLabel('buildPerimetricMaterialOther') . $this->forms['datadryasphaltic']->getInput('buildPerimetricMaterialOther') ?>
                                        </div>
                                    </div>
                                </div>
				
				
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('needsPlaster') . $this->forms['datadryasphaltic']->getInput('needsPlaster') ?>
                                    <div class="subelement" id="plasterMeterHolder">
                                        <?php echo $this->forms['datadryasphaltic']->getLabel('plasterMeters') . $this->forms['datadryasphaltic']->getInput('plasterMeters') ?>
                                    </div>
				</div>
				<div class="formelm">
					
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('areMetalsForCut') . $this->forms['datadryasphaltic']->getInput('areMetalsForCut') ?>
				</div>
				<div class="formelm">
                                    <?php echo $this->forms['datadryasphaltic']->getLabel('arePillars') . $this->forms['datadryasphaltic']->getInput('arePillars') ?>
                                    <div class="subelement" id="pillarsMetersHolder">
                                        <?php echo $this->forms['datadryasphaltic']->getLabel('pillarsMeters') . $this->forms['datadryasphaltic']->getInput('pillarsMeters') ?>
                                    </div>
                                </div>
				<div class="formelm" >
                                    <?php echo $this->forms['datadryasphaltic']->getLabel('needsMarbleFill') . $this->forms['datadryasphaltic']->getInput('needsMarbleFill') ?>
                                    <div class="subelement" id="marbleFillMetersHolder" >
					<?php echo $this->forms['datadryasphaltic']->getLabel('marbleFillMeters') . $this->forms['datadryasphaltic']->getInput('marbleFillMeters') ?>
                                    </div>
                                </div>
				<div class="formelm">
                                    <?php echo $this->forms['datadryasphaltic']->getLabel('areSideBuildings') . $this->forms['datadryasphaltic']->getInput('areSideBuildings') ?>
                                    <div class="subelement" id="joinInsulationHolder">
                                        <?php echo $this->forms['datadryasphaltic']->getLabel('joinInsulation') . $this->forms['datadryasphaltic']->getInput('joinInsulation') ?>
                                    </div>
                                </div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('areObstacles') . $this->forms['datadryasphaltic']->getInput('areObstacles') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('areObstaclesInsulation') . $this->forms['datadryasphaltic']->getInput('areObstaclesInsulation') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('areEpoxic') . $this->forms['datadryasphaltic']->getInput('areEpoxic') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('areCables') . $this->forms['datadryasphaltic']->getInput('areCables') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('isWater') . $this->forms['datadryasphaltic']->getInput('isWater') ?>
                                    <div class="subelement" id="waterSupplyNoHolder">
                                	<?php echo $this->forms['datadryasphaltic']->getLabel('waterSupplyNo') . $this->forms['datadryasphaltic']->getInput('waterSupplyNo') ?>
                                    </div>
                                </div>
				<div class="formelm combo wide c3">
					<?php echo $this->forms['datadryasphaltic']->getLabel('isNeighborWater') . $this->forms['datadryasphaltic']->getInput('isNeighborWater') ?>
                                    <div class="subelement" id="neighborNameHolder">
					<?php echo $this->forms['datadryasphaltic']->getLabel('neighborName') . $this->forms['datadryasphaltic']->getInput('neighborName') ?>
                                    </div>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('isCurrent') . $this->forms['datadryasphaltic']->getInput('isCurrent') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('canWash') . $this->forms['datadryasphaltic']->getInput('canWash') ?>
				</div>
				<?php /**
				<div class="formelm c3">
					<?php echo $this->forms['datadryasphaltic']->getLabel('canWashComments') . $this->forms['datadryasphaltic']->getInput('canWashComments') ?>
				</div>
				**/ ?>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('isPhotoVoltPrediction') . $this->forms['datadryasphaltic']->getInput('isPhotoVoltPrediction') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('domaHeight') . $this->forms['datadryasphaltic']->getInput('domaHeight') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('idMediaLift') . $this->forms['datadryasphaltic']->getInput('idMediaLift') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('areMarbleLadders') . $this->forms['datadryasphaltic']->getInput('areMarbleLadders') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadryasphaltic']->getLabel('genericPhotos') . $this->forms['datadryasphaltic']->getInput('genericPhotos') ?>
				</div>

				<div class="dry">
					<div class="elg-column">
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('buildingJoints') . $this->forms['datadryasphaltic']->getInput('buildingJoints') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('solarBoiler') . $this->forms['datadryasphaltic']->getInput('solarBoiler') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('airDuct') . $this->forms['datadryasphaltic']->getInput('airDuct') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('pillar') . $this->forms['datadryasphaltic']->getInput('pillar') ?>
						</div>
					</div>

					<div class="elg-column">
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('climatistic') . $this->forms['datadryasphaltic']->getInput('climatistic') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('antenna') . $this->forms['datadryasphaltic']->getInput('antenna') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('badplaster') . $this->forms['datadryasphaltic']->getInput('badplaster') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('roughplaster') . $this->forms['datadryasphaltic']->getInput('roughplaster') ?>
						</div>
					</div>

					<div class="elg-column">
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('photovoltaic') . $this->forms['datadryasphaltic']->getInput('photovoltaic') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('chimney') . $this->forms['datadryasphaltic']->getInput('chimney') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('metalbars') . $this->forms['datadryasphaltic']->getInput('metalbars') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('cables') . $this->forms['datadryasphaltic']->getInput('cables') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datadryasphaltic']->getLabel('web') . $this->forms['datadryasphaltic']->getInput('web') ?>
						</div>
					</div>
				</div>


				<div class="formelm c3">
				   <hr />
				   <?php 
				   require JPATH_COMPONENT . '/layouts/datapartnextstep.php';
					echo $this->forms['datadryasphaltic']->getLabel('technicianComments') . $this->forms['datadryasphaltic']->getInput('technicianComments') ?>
				</div>
                                <div class="clearfix">&nbsp;</div>
                                
                                 <!-- ?php require 'partsignatures.php' ? -->
            </div>
            
        </div>
        <?php require 'partandroidformfooter.php'; ?>
		
    </form>
             
          
</div>
<script type="text/javascript" type="text/javacript" src="media/com_elgergon/js/calculate.js" ></script>
<script language="javascript" type="text/javascript" src="media/com_elgergon/js/canvaspaint.js"></script>
<script type="text/javascript">
        jQuery(document).ready(function(){
            jQuery("input[type='radio']").click(function(event){
               toggleItem(event.target);
            });
            
            jQuery("select").change(function(event){
               toggleItem(event.target);
            });
            
            jQuery("input[type='radio']:checked").each(function(index, elm){
                toggleItem(elm);
            });
            jQuery("select").each(function(index, elm){
                toggleItem(elm);
            });
        });
               
        
        function toggleItem(itm){
            switch(itm.name)
            {
             case 'needsMechanicSupport' :  
                 if(itm.value == 0) {
                    jQuery('#mechanicSupportSizeHolder').hide();
                }
                else {
                    jQuery('#mechanicSupportSizeHolder').show();
                }
                break;
            
            case 'needsBuildPerimetric':
                if(itm.value ==0)
                    jQuery('#perimetricHeightHolder').hide();
                else
                    jQuery('#perimetricHeightHolder').show();
                break;
            case 'idBuildPerimetricMaterial' :
                if(itm.value == 4) {                    
                    jQuery('#buildMaterialOtherHolder').show();
                }
                else {
                    jQuery('#buildMaterialOtherHolder').hide();
                }
                break;
            case 'needsPlaster' :
                if(itm.value == 0) {
                   jQuery('#plasterMeterHolder').hide();
                }
                else {
                    jQuery('#plasterMeterHolder').show();
                }
                break;
            case 'arePillars' :
                if(itm.value == 0) {
                    jQuery('#pillarsMetersHolder').hide();
                }
                else {
                    jQuery('#pillarsMetersHolder').show();
                }
                break; 
            case 'needsMarbleFill' :
                if(itm.value == 0) {
                    jQuery('#marbleFillMetersHolder').hide();
                }
                else {
                    jQuery('#marbleFillMetersHolder').show();
                }
                break; 
             case 'areSideBuildings' :
                if(itm.value == 0) {
                    jQuery('#joinInsulationHolder').hide();
                }
                else {
                    jQuery('#joinInsulationHolder').show();
                }
                break;
            case 'isWater' :
                if(itm.value == 0) {
                    jQuery('#waterSupplyNoHolder').hide();
                }
                else {
                    jQuery('#waterSupplyNoHolder').show();
                }
                break;
            case 'isNeighborWater' :
                if(itm.value == 0) {
                    jQuery('#neighborNameHolder').hide();
                }
                else {
                    jQuery('#neighborNameHolder').show();
                }
                break;
        
            }
            
            
            
        }
        
        
   </script>