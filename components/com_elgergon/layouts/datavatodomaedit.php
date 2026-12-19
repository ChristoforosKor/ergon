<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Data stamped edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  *
  */
?>

<div class="elg">
     <?php require 'partprojecthead.php' ?>

    <form method="post" action="<?php echo $this->formsActions['datavatodoma'] ?>" id="adminForm">
        <?php

            echo $this->forms['datavatodoma']->getInput('id');
            echo $this->forms['datavatodoma']->getInput('idProjectState');
            echo $this->forms['projectstate']->getInput('idProjectStepState');
            echo JHtml::_('form.token');
        ?>
        <div class="form">
			<div class="elg-sections c3" >
                <h3><?php echo JText::_('COM_ELGERGON_FLOORELEVATION_INTERNALMEASURES') ?></h3>

                <div class="formelm cols">
                    <div class="col">
                       
                       <?php echo  $this->forms['datavatodoma']->getLabel('measurementsHypsometriesOutside'), ' ', $this->forms['datavatodoma']->getInput('eqmeasurementsHypsometriesOutside'), ' ', $this->forms['datavatodoma']->getInput('measurementsHypsometriesOutside'); ?>
                    </div>
                     <div class="col">
                       <?php echo  $this->forms['datavatodoma']->getLabel('measurementsHypsometriesInside'), ' ', $this->forms['datavatodoma']->getInput('eqmeasurementsHypsometriesInside'), ' ', $this->forms['datavatodoma']->getInput('measurementsHypsometriesInside'); ?>
                    </div>
                </div>
                <div class="formelm cols">
                    <div class="col">
                       <?php echo  $this->forms['datavatodoma']->getLabel('measurementAreaOutside'), ' ', $this->forms['datavatodoma']->getInput('eqmeasurementAreaOutside'), ' ', $this->forms['datavatodoma']->getInput('measurementAreaOutside'); ?>
                    </div>
                   <div class="col">
                       <?php echo  $this->forms['datavatodoma']->getLabel('measurementAreaInside'), ' ', $this->forms['datavatodoma']->getInput('eqmeasurementAreaInside'), ' ', $this->forms['datavatodoma']->getInput('measurementAreaInside'); ?>
                    </div>                    
                </div>
                <div class="formelm cols">
                    <div class="col">                                                                                                                   
                       <?php echo  $this->forms['datavatodoma']->getLabel('measurementPerimetricOutside'), ' ', $this->forms['datavatodoma']->getInput('eqmeasurementPerimetricOutside'), ' ', $this->forms['datavatodoma']->getInput('measurementPerimetricOutside'); ?>
                    </div>
                    <div class="col">                                                                                                                   
                       <?php echo  $this->forms['datavatodoma']->getLabel('measurementPerimetricInside'), ' ', $this->forms['datavatodoma']->getInput('eqmeasurementPerimetricInside'), ' ', $this->forms['datavatodoma']->getInput('measurementPerimetricInside'); ?>
                    </div>                    
                </div>

				<h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
                                                                <?php /** ?>
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('antiVibrationMebrane') . $this->forms['datavatodoma']->getInput('antiVibrationMebrane') ?>
                </div>
                                                                 * 8
                                                                 */
                                                                ?>
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('opticalArea') . $this->forms['datavatodoma']->getInput('opticalArea') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('opticalHydraulic') . $this->forms['datavatodoma']->getInput('opticalHydraulic') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('pipeDig') . $this->forms['datavatodoma']->getInput('pipeDig') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('isBalconySlopeEnough') . $this->forms['datavatodoma']->getInput('isBalconySlopeEnough') ?>
                </div>
				
				
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('isTileClean') . $this->forms['datavatodoma']->getInput('isTileClean') ?>
                </div>
                <div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('isCurrentWater') . $this->forms['datavatodoma']->getInput('isCurrentWater') ?>
                     <div class="subelement" id="waterSupplyNoHolder">
                        <?php echo $this->forms['datavatodoma']->getLabel('waterSupplyNo') . $this->forms['datavatodoma']->getInput('waterSupplyNo') ?>
                    </div>
                </div>
               
				<div class="formelm combo wide c3">
					<?php echo $this->forms['datavatodoma']->getLabel('canNeighbourWater') . $this->forms['datavatodoma']->getInput('canNeighbourWater') ?>
                                    <div class="subelement" id="neigbourWaterHolder">
                                            <?php echo $this->forms['datavatodoma']->getLabel('neighbourWater') . $this->forms['datavatodoma']->getInput('neighbourWater') ?>
                                    </div>
				</div>
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('isCurrent') . $this->forms['datavatodoma']->getInput('isCurrent') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('canPressWashed') . $this->forms['datavatodoma']->getInput('canPressWashed') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('canTow') . $this->forms['datavatodoma']->getInput('canTow') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('needLicenseCloseRoad') . $this->forms['datavatodoma']->getInput('needLicenseCloseRoad') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datavatodoma']->getLabel('isInformCoverMarble') . $this->forms['datavatodoma']->getInput('isInformCoverMarble') ?>
                </div>
                    <hr>
                    <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooter.php' ; ?>
            </div>
            <div class="clear-fix">&nbsp;</div>
                <?php
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?>


        </div>

    </form>
     <div class="right" >
        <?php // require JPATH_COMPONENT_SITE . '/common/html/deleteitembutton.php'?>
    </div>


</div>
<script type="text/javascript" type="text/javacript" src="media/com_elgergon/js/calculate.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>   
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>   

<script type="text/javascript">
        var father = null;
        
        
                
        jQuery(document).ready(function(){
           
            father = jQuery(jQuery('div.elg div.form div.elg-sections')[0]);
            father.find("input[type='radio']").click(function(event){
                                toggleItem(event.target);
                        
            });
            
            father.find("select").change(function(event){
               toggleItem(event.target);
            });
            
            father.find("input[type='radio']:checked").each(function(index, elm){
                toggleItem(elm);
            });
            father.find("select").each(function(index, elm){
                toggleItem(elm);
            });
        });
               
        
        function toggleItem(itm){
            switch(itm.name)
            {
             case 'isCurrentWater' :  
                 if(itm.value == 0) {
                     father.find('#waterSupplyNoHolder').hide();
                }
                else {
                    father.find('#waterSupplyNoHolder').show();
                }
                break;
             case 'canNeighbourWater' :  
                 if(itm.value == 0) {
                    father.find('#neigbourWaterHolder').hide();
                }
                else {
                    father.find('#neigbourWaterHolder').show();
                }
                break;
            case 'needsOldRip':
                if(itm.value ==0){
                    father.find('#idBraceholder').hide();
                    
                }
                else {
                    father.find('#idBraceholder').show();
                }
                break;
            case 'idBrace' :
                if(itm.value ==0){
                    father.find('#idBraceOtherHolder').show();
                    
                }
                else {
                    father.find('#idBraceOtherHolder').hide();
                }
                break;
            case 'areDereWaters' :
                
                if(itm.value == 0) {                    
                    father.find('#idDereHolder').hide();
               }
                else {
                    father.find('#idDereHolder').show();
                }
                break;
            case 'idGutterFutureProblems' :
                if(itm.value == 0) 
                    father.find('#futureProblemOtherHolder').show();                    
                else                                
                    father.find('#futureProblemOtherHolder').hide();                   
                break;
            case 'areExistingObstacles' :
                if(itm.value == 0)
                    father.find('#idObstaclesHolder').hide();
                else        
                    father.find('#idObstaclesHolder').show();
                break; 
            }     
        }     
   </script>