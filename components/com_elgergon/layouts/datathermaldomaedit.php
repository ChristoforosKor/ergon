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
?>

<div class="elg">
     <?php require 'partprojecthead.php' ?>
   
    <form method="post" action="<?php echo $this->formsActions['datathermaldoma'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['datathermaldoma']->getInput('id');
            echo $this->forms['datathermaldoma']->getInput('idProjectState');
            echo $this->forms['projectstate']->getInput('idProjectStepState');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <div>
                                    <?php require_once JPATH_COMPONENT_SITE . '/layouts/datathermalcommonedit.php'; ?>
                                </div>
              
			<div class="elg-sections c3">
				<h3><?php echo JText::_('COM_ELGERGON_MEASURES') ?></h3>

                                
				<div class="formelm cols">
                                    <div class="col">
					<?php echo $this->forms['hypsometry']->getLabel('hypsometries') , ' ' , $this->forms['hypsometry']->getInput('eqhypsometries'), ' ', $this->forms['hypsometry']->getInput('hypsometries') ?>
                                     
                                    </div>
                                   
                                
                                    <div class="col" >
                                    	<?php echo $this->forms['hypsometry']->getLabel('area'),  ' ', $this->forms['hypsometry']->getInput('eqarea'), ' ',  $this->forms['hypsometry']->getInput('area') ?>
                                      
                                    </div>
                                </div>
                                <div  class="formelm cols" >
                                    <div class="col">
					<?php echo $this->forms['hypsometry']->getLabel('perimeter') , ' ' ,  $this->forms['hypsometry']->getInput('eqperimeter'), ' ', $this->forms['hypsometry']->getInput('perimeter') ?>
                                       
                                    </div>
                                </div>
				<h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
				
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('opticalArea') . $this->forms['datathermaldoma']->getInput('opticalArea') ?>
                                    
                                </div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('opticalThermal') . $this->forms['datathermaldoma']->getInput('opticalThermal') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('hasPlacesMoistMeter') . $this->forms['datathermaldoma']->getInput('hasPlacesMoistMeter') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('isAlreadyThermal') . $this->forms['datathermaldoma']->getInput('isAlreadyThermal') ?>
				</div>
				<div class="formelm">
                                    <?php echo $this->forms['datathermaldoma']->getLabel('isAlreadyDry') . $this->forms['datathermaldoma']->getInput('isAlreadyDry') ?>
                                    <div class="subelement" id="needsAlreadyRipHolder" >
					<?php echo $this->forms['datathermaldoma']->getLabel('needsAlreadyRip') . $this->forms['datathermaldoma']->getInput('needsAlreadyRip') ?>
                                    </div>
                                </div>
				
				<div class="formelm">
                                    <?php echo $this->forms['datathermaldoma']->getLabel('needsMechanicSupport') . $this->forms['datathermaldoma']->getInput('needsMechanicSupport') ?>
                                    <div class="subelement" id="mechanicSupportSizeHolder" >
                                    	<?php echo $this->forms['datathermaldoma']->getLabel('mechanicSupportSize') .$this->forms['datathermaldoma']->getInput('mechanicSupportSize'); ?>
                                    </div>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('areEnoughSlopes') . $this->forms['datathermaldoma']->getInput('areEnoughSlopes') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('isMoisture') . $this->forms['datathermaldoma']->getInput('isMoisture') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('areGuttersEnough') . $this->forms['datathermaldoma']->getInput('areGuttersEnough') ?>
				</div>
				<div class="formelm small-dropdowns" id="guttersData">
					<table>
						<tr>
							<td><?php echo $this->forms['datathermaldoma']->getLabel('gutterType1') ?></td>
							<td><?php echo $this->forms['datathermaldoma']->getInput('gutterType1') ?></td>
							<td><?php echo $this->forms['datathermaldoma']->getInput('gutterPC1') ?></td>
							<td><?php echo $this->forms['datathermaldoma']->getInput('gutterF1') ?></td>
						</tr>
						<tr>
							<td><?php echo $this->forms['datathermaldoma']->getLabel('gutterType2') ?></td>
							<td><?php echo $this->forms['datathermaldoma']->getInput('gutterType2') ?></td>
							<td><?php echo $this->forms['datathermaldoma']->getInput('gutterPC2') ?></td>
							<td><?php echo $this->forms['datathermaldoma']->getInput('gutterF2') ?></td>
						</tr>
						<tr>
							<td><?php echo $this->forms['datathermaldoma']->getLabel('gutterType3') ?></td>
							<td><?php echo $this->forms['datathermaldoma']->getInput('gutterType3') ?></td>
							<td><?php echo $this->forms['datathermaldoma']->getInput('gutterPC3') ?></td>
							<td><?php echo $this->forms['datathermaldoma']->getInput('gutterF3') ?></td>
						</tr>
					</table>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('needsLeads') . $this->forms['datathermaldoma']->getInput('needsLeads') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('needsBuildPerimetric') . $this->forms['datathermaldoma']->getInput('needsBuildPerimetric') ?>
                                        <div class="subelement" id="buildPerimetricHolder">
                                            <?php echo $this->forms['datathermaldoma']->getLabel('buildPerimetricHeight') . $this->forms['datathermaldoma']->getInput('buildPerimetricHeight') ?>
                                            <?php echo $this->forms['datathermaldoma']->getLabel('idBuildPerimetricMaterial') . $this->forms['datathermaldoma']->getInput('idBuildPerimetricMaterial') ?>
                                            <div class="subelement" id="buildPerimetricMaterialOtherHolder">
                                                <?php echo $this->forms['datathermaldoma']->getLabel('buildPerimetricMaterialOther') . $this->forms['datathermaldoma']->getInput('buildPerimetricMaterialOther') ?>
                                            </div>
                                        </div>
                                </div>
				<div class="formelm">
                                    <?php echo $this->forms['datathermaldoma']->getLabel('needsPlaster') . $this->forms['datathermaldoma']->getInput('needsPlaster') ?>
                                    <div class="subelement" id="plasterMetersHolder" >
                                        <?php echo  $this->forms['datathermaldoma']->getLabel('plasterMeters') .$this->forms['datathermaldoma']->getInput('plasterMeters') ?>
                                    </div>
				</div>
				<div class="formelm">
                                    
					<?php echo $this->forms['datathermaldoma']->getLabel('areMetalsForCut') . $this->forms['datathermaldoma']->getInput('areMetalsForCut') ?>
				</div>
                                <div class="formelm">
                                    
					<?php echo $this->forms['datathermaldoma']->getLabel('areMetalForEnclose') . $this->forms['datathermaldoma']->getInput('areMetalForEnclose') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('arePillars') . $this->forms['datathermaldoma']->getInput('arePillars') ?>
                                    <div class="subelelement" id="pillarsMetersHolder" >
					<?php echo $this->forms['datathermaldoma']->getLabel('pillarsMeters') . $this->forms['datathermaldoma']->getInput('pillarsMeters')  ?>
                                    </div>
				</div>
				<div class="formelm">
                                    <?php echo $this->forms['datathermaldoma']->getLabel('needsMarbleFill') . $this->forms['datathermaldoma']->getInput('needsMarbleFill') ?>
                                    <div class="subelement" id="marbleFillMetersHolder" >
					<?php echo $this->forms['datathermaldoma']->getLabel('marbleFillMeters') . $this->forms['datathermaldoma']->getInput('marbleFillMeters') ?>
                                    </div>
				</div>
				<div class="formelμ">
					<?php echo $this->forms['datathermaldoma']->getLabel('areSideBuildings') . $this->forms['datathermaldoma']->getInput('areSideBuildings') ?>
                                    <div class="subelement" id="joinInsulationHolder">
					<?php echo  $this->forms['datathermaldoma']->getLabel('joinInsulation') . $this->forms['datathermaldoma']->getInput('joinInsulation')?>
                                    </div>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('areObstacles') . $this->forms['datathermaldoma']->getInput('areObstacles') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('areObstaclesInsulation') . $this->forms['datathermaldoma']->getInput('areObstaclesInsulation') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('areEpoxic') . $this->forms['datathermaldoma']->getInput('areEpoxic') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('areCables') . $this->forms['datathermaldoma']->getInput('areCables') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('isWater') . $this->forms['datathermaldoma']->getInput('isWater') ?>
                                    <div class="subelement" id="waterSupplyNoHolder">
					<?php echo $this->forms['datathermaldoma']->getLabel('waterSupplyNo') . $this->forms['datathermaldoma']->getInput('waterSupplyNo') ?>
                                    </div>
				</div>
                                <div class="formelm combo wide c3">
                                    <?php echo $this->forms['datathermaldoma']->getLabel('isNeighborWater') . $this->forms['datathermaldoma']->getInput('isNeighborWater') ?>
                                    <div class="subelement" id="neighborNameHolder" >
					<?php echo $this->forms['datathermaldoma']->getLabel('neighborName') . $this->forms['datathermaldoma']->getInput('neighborName') ?>
                                    </div>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('canWash') . $this->forms['datathermaldoma']->getInput('canWash') ?>
				</div>
				
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('isCurrent') . $this->forms['datathermaldoma']->getInput('isCurrent') ?>
				</div>
                                <?php
                                /**
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('canWashComments') . $this->forms['datathermaldoma']->getInput('canWashComments') ?>
				</div>
                                 * **/
                                
                                 ?>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('canTow') . $this->forms['datathermaldoma']->getInput('canTow') ?>
				</div>
                                <?php
                                /**
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('canTowComments') . $this->forms['datathermaldoma']->getInput('canTowComments') ?>
				</div>
                                 * 
                                 */
                                ?>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('needsLicense') . $this->forms['datathermaldoma']->getInput('needsLicense') ?>
				</div>
                                <?php
                                /**
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('needsLicenseComments') . $this->forms['datathermaldoma']->getInput('needsLicenseComments') ?>
				</div>
                                 * 
                                 */
                                ?>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('isPhotoVoltPrediction') . $this->forms['datathermaldoma']->getInput('isPhotoVoltPrediction') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('domaHeight') . $this->forms['datathermaldoma']->getInput('domaHeight') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('idMediaLift') . $this->forms['datathermaldoma']->getInput('idMediaLift') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('areMarbleLadders') . $this->forms['datathermaldoma']->getInput('areMarbleLadders') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datathermaldoma']->getLabel('genericPhotos') . $this->forms['datathermaldoma']->getInput('genericPhotos') ?>
				</div>

				<div class="dry">
					<div class="elg-column">
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('buildingJoints') . $this->forms['datathermaldoma']->getInput('buildingJoints') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('solarBoiler') . $this->forms['datathermaldoma']->getInput('solarBoiler') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('airDuct') . $this->forms['datathermaldoma']->getInput('airDuct') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('pillar') . $this->forms['datathermaldoma']->getInput('pillar') ?>
						</div>
					</div>

					<div class="elg-column">
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('climatistic') . $this->forms['datathermaldoma']->getInput('climatistic') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('antenna') . $this->forms['datathermaldoma']->getInput('antenna') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('badplaster') . $this->forms['datathermaldoma']->getInput('badplaster') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('roughplaster') . $this->forms['datathermaldoma']->getInput('roughplaster') ?>
						</div>
					</div>

					<div class="elg-column">
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('photovoltaic') . $this->forms['datathermaldoma']->getInput('photovoltaic') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('chimney') . $this->forms['datathermaldoma']->getInput('chimney') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('metalbars') . $this->forms['datathermaldoma']->getInput('metalbars') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('cables') . $this->forms['datathermaldoma']->getInput('cables') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('web') . $this->forms['datathermaldoma']->getInput('web') ?>
						</div>
					</div>
				</div>
				
				<div class="dry">
					<div class="elg-column c50">
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('oilPerYear') . $this->forms['datathermaldoma']->getInput('oilPerYear') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('electricityPerYear') . $this->forms['datathermaldoma']->getInput('electricityPerYear') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('totalFrameNumber') . $this->forms['datathermaldoma']->getInput('totalFrameNumber') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('totalFrameArea') . $this->forms['datathermaldoma']->getInput('totalFrameArea') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('burnerPower') . $this->forms['datathermaldoma']->getInput('burnerPower') ?>
						</div>
					</div>

					<div class="elg-column c50">
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('idFrameType') . $this->forms['datathermaldoma']->getInput('idFrameType') ?>
						</div>
						<div class="formelm line-input">
							<?php echo $this->forms['datathermaldoma']->getLabel('idGlassType') . $this->forms['datathermaldoma']->getInput('idGlassType') ?>
						</div>
						<div class="formelm">
							<?php echo $this->forms['datathermaldoma']->getLabel('areFramesRecent') . $this->forms['datathermaldoma']->getInput('areFramesRecent') ?>
						</div>
						<div class="formelm">
							<?php echo $this->forms['datathermaldoma']->getLabel('isSolarBoiler') . $this->forms['datathermaldoma']->getInput('isSolarBoiler') ?>
						</div>
					</div>
				</div>

				<hr>
                                <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooter.php' ?>
				
				
            </div>
		</div>
                <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?> 
             
           
     
             
    </form>
</div>

<div class="right" >
<?php // require JPATH_COMPONENT_SITE . '/common/html/deleteitembutton.php'?>
</div>
	 
   <script type="text/javascript" type="text/javacript" src="media/com_elgergon/js/calculate.js" ></script>
  

<script type="text/javascript">
        var father = null;
        
        
                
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
             case 'isAlreadyDry':
                if(itm.value == 0)
                    jQuery('#needsAlreadyRipHolder').hide();
                else 
                    jQuery('#needsAlreadyRipHolder').show();
                 break;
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
                    jQuery('#buildPerimetricHolder').hide();
                else
                    jQuery('#buildPerimetricHolder').show();
                break;
            case 'idBuildPerimetricMaterial' :
                if(itm.value == 4) {                    
                    jQuery('#buildPerimetricMaterialOtherHolder').show()
                }
                else { 
                    jQuery('#buildPerimetricMaterialOtherHolder').hide();
                }
                break;
            case 'needsPlaster' :
                if(itm.value == 0) {
                    jQuery('#plasterMetersHolder').hide();
                }
                else {
                    jQuery('#plasterMetersHolder').show();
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
   
