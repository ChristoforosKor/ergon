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

    <form method="post" action="<?php echo $this->formsActions['datafloorelevation'] ?>" id="adminForm">
           <?php require_once JPATH_COMPONENT_SITE . '/layouts/datathermalcommonedit.php'; ?>
        <?php

            echo $this->forms['datafloorelevation']->getInput('id');
            echo $this->forms['datafloorelevation']->getInput('idProjectState');
            echo $this->forms['projectstate']->getInput('idProjectStepState');
            echo JHtml::_('form.token');
        ?>
        <div class="form">
			<div class="elg-sections c3" >
                <h3><?php echo JText::_('COM_ELGERGON_FLOORELEVATION_INTERNALMEASURES') ?></h3>

                <div class="formelm cols">
                    <div class="col">
                       
                       <?php echo  $this->forms['datafloorelevation']->getLabel('measurementsHypsometriesOutside'), ' ', $this->forms['datafloorelevation']->getInput('eqmeasurementsHypsometriesOutside') , ' ', $this->forms['datafloorelevation']->getInput('measurementsHypsometriesOutside'); ?>
                    </div>
                     <div class="col">
                       <?php echo  $this->forms['datafloorelevation']->getLabel('measurementsHypsometriesInside'), ' ', $this->forms['datafloorelevation']->getInput('eqmeasurementsHypsometriesInside'), ' ', $this->forms['datafloorelevation']->getInput('measurementsHypsometriesInside') ?>
                    </div>
                </div>
                <div class="formelm cols">
                    <div class="col">
                       <?php echo  $this->forms['datafloorelevation']->getLabel('measurementAreaOutside'), ' ',$this->forms['datafloorelevation']->getInput('eqmeasurementAreaOutside'), ' ' ,$this->forms['datafloorelevation']->getInput('measurementAreaOutside') ?>
                    </div>
                   <div class="col">
                       <?php echo  $this->forms['datafloorelevation']->getLabel('measurementAreaInside'), ' ',$this->forms['datafloorelevation']->getInput('eqmeasurementAreaInside'), ' ', $this->forms['datafloorelevation']->getInput('measurementAreaInside') ?>
                    </div>                    
                </div>
                <div class="formelm cols">
                    <div class="col">
                       <?php echo  $this->forms['datafloorelevation']->getLabel('measurementPerimetricOutside'), ' ',$this->forms['datafloorelevation']->getInput('eqmeasurementPerimetricOutside'), ' ', $this->forms['datafloorelevation']->getInput('measurementPerimetricOutside'); ?>
                    </div>
                    <div class="col">
                       <?php echo  $this->forms['datafloorelevation']->getLabel('measurementPerimetricInside'),' ', $this->forms['datafloorelevation']->getInput('eqmeasurementPerimetricInside'), ' ', $this->forms['datafloorelevation']->getInput('measurementPerimetricInside') ?>
                    </div>                    
                </div>

				<h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
                                                                <?php /** ?>
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('antiVibrationMebrane') . $this->forms['datafloorelevation']->getInput('antiVibrationMebrane') ?>
                </div>
                                                                 * 8
                                                                 */
                                                                ?>
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('opticalArea') . $this->forms['datafloorelevation']->getInput('opticalArea') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('opticalHydraulic') . $this->forms['datafloorelevation']->getInput('opticalHydraulic') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('pipeDig') . $this->forms['datafloorelevation']->getInput('pipeDig') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('isBalconySlopeEnough') . $this->forms['datafloorelevation']->getInput('isBalconySlopeEnough') ?>
                </div>
				
				
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('isTileClean') . $this->forms['datafloorelevation']->getInput('isTileClean') ?>
                </div>
                <div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('isCurrentWater') . $this->forms['datafloorelevation']->getInput('isCurrentWater') ?>
                     <div class="subelement" id="waterSupplyNoHolder">
                        <?php echo $this->forms['datafloorelevation']->getLabel('waterSupplyNo') . $this->forms['datafloorelevation']->getInput('waterSupplyNo') ?>
                    </div>
                </div>
               
				<div class="formelm combo wide c3">
					<?php echo $this->forms['datafloorelevation']->getLabel('canNeighbourWater') . $this->forms['datafloorelevation']->getInput('canNeighbourWater') ?>
                                    <div class="subelement" id="neigbourWaterHolder">
                                            <?php echo $this->forms['datafloorelevation']->getLabel('neighbourWater') . $this->forms['datafloorelevation']->getInput('neighbourWater') ?>
                                    </div>
				</div>
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('isCurrent') . $this->forms['datafloorelevation']->getInput('isCurrent') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('canPressWashed') . $this->forms['datafloorelevation']->getInput('canPressWashed') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('canTow') . $this->forms['datafloorelevation']->getInput('canTow') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('needLicenseCloseRoad') . $this->forms['datafloorelevation']->getInput('needLicenseCloseRoad') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datafloorelevation']->getLabel('isInformCoverMarble') . $this->forms['datafloorelevation']->getInput('isInformCoverMarble') ?>
                </div>

				<hr>

				<div class="formelm">
                                     <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooter.php' ?>	
   				</div>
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
<!--<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>   
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>   -->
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