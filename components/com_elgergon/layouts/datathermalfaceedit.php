<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Dry basement edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  *
  */
?>

<div class="elg">
     <?php require 'partprojecthead.php' ?>

    <form method="post" action="<?php echo $this->formsActions['datathermalface'] ?>" id="adminForm">
        <?php

            echo $this->forms['datathermalface']->getInput('id');
            echo $this->forms['datathermalface']->getInput('idProjectState');
            echo $this->forms['projectstate']->getInput('idProjectStepState');
            echo JHtml::_('form.token');
        ?>
        <div class="form">
            <?php require_once JPATH_COMPONENT_SITE . '/layouts/datathermalcommonedit.php'; ?>
             <div class="elg-sections c3" >
				<h3><?php echo JText::_('COM_ELGERGON_MEASURES') ?></h3>

                <div class="formelm cols">
                    <div class="col ">
                       <?php echo  $this->forms['hypsometry']->getLabel('measurementArea'), ' ', $this->forms['hypsometry']->getInput('eqmeasurementArea'), ' ', $this->forms['hypsometry']->getInput('measurementArea') ?> 
                    </div>
                    <div class="col ">
                       <?php echo  $this->forms['hypsometry']->getLabel('measurementFrameMeters'), ' ', $this->forms['hypsometry']->getInput('eqmeasurementFrameMeters'), ' ',$this->forms['hypsometry']->getInput('measurementFrameMeters'); ?> 
                    </div>
                </div>

                <div class="formelm cols">
                    <div class="col ">
                       <?php echo  $this->forms['hypsometry']->getLabel('measurementCornerStuff'), ' ', $this->forms['hypsometry']->getInput('eqmeasurementCornerStuff'), ' ', $this->forms['hypsometry']->getInput('measurementCornerStuff'); ?>
                    </div>
                    <div class="col ">
                       <?php echo  $this->forms['hypsometry']->getLabel('measurementSkoties'), ' ', $this->forms['hypsometry']->getInput('eqmeasurementSkoties'), ' ', $this->forms['hypsometry']->getInput('measurementSkoties'); ?>
                    </div>
                </div>

                <div class="formelm cols">
                    <div class="col ">
                       <?php echo  $this->forms['hypsometry']->getLabel('measurmentKornizes'), ' ', $this->forms['hypsometry']->getInput('eqmeasurmentKornizes'), ' ', $this->forms['hypsometry']->getInput('measurmentKornizes'); ?>
                    </div>
                    <div class="col ">
                       <?php echo  $this->forms['hypsometry']->getLabel('measurementBoxesPipes'), ' ', $this->forms['hypsometry']->getInput('eqmeasurementBoxesPipes'), ' ', $this->forms['hypsometry']->getInput('measurementBoxesPipes'); ?>
                    </div>
                </div>
                
                <div class="formelm cols">
                    <div class="col ">
                       <?php echo  $this->forms['hypsometry']->getLabel('measurementLampades'), ' ', $this->forms['hypsometry']->getInput('eqmeasurementLampades'), ' ', $this->forms['hypsometry']->getInput('measurementLampades'); ?>
                    </div>
                </div>
                <div class="formelm cols"> 
                    <div class="col ">
                        <?php echo $this->forms['datathermalface']->getLabel('dryzone') . $this->forms['datathermalface']->getInput('dryzone') ?> 
                    </div>
                    <div class="col ">
                        <?php echo $this->forms['datathermalface']->getLabel('startdryzone') . $this->forms['datathermalface']->getInput('startdryzone') ?> 
                    </div>
                </div>
                <div class="formelm cols"> 
                    <div class="col">
                        <?php echo  $this->forms['datathermalface']->getLabel('runningSupport') . $this->forms['datathermalface']->getInput('runningSupport') ?> 
                    </div>
                    <?php /**
                    <div class="col">
                        <?php echo $this->forms['datathermalface']->getLabel('frameThick') . $this->forms['datathermalface']->getInput('frameThick') ?>
                    </div>
                     * **
                     */ ?>
                </div>
            </div>
            <div class="elg-sections c3" >
                                
                                
                                
                                
                <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>

               
              
              
               

                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('opticalArea') . $this->forms['datathermalface']->getInput('opticalArea') ?>
                </div>
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('opticalThermal') . $this->forms['datathermalface']->getInput('opticalThermal')  ?>
                </div>

                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('idFillType') . $this->forms['datathermalface']->getInput('idFillType') ?>
                </div>
                  <div class="formelm">
                   <?php echo  $this->forms['datathermalface']->getLabel('idFrameType') . $this->forms['datathermalface']->getInput('idFrameType') ?>
                </div>
                 <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('idHighestPlaceWork') . ' ' . $this->forms['datathermalface']->getInput('idHighestPlaceWork')  ?>
                </div>
                <div class="formelm">
                   <?php echo  $this->forms['datathermalface']->getLabel('isBalconyWorksNeeded') . $this->forms['datathermalface']->getInput('isBalconyWorksNeeded') ?>
                </div>
               
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('isCustomerInformed') . $this->forms['datathermalface']->getInput('isCustomerInformed') ?>
                </div>
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('idPadAbility') . $this->forms['datathermalface']->getInput('idPadAbility') ?>
                </div>
                <div class="formelm">
                    <?php 
                        echo $this->forms['datathermalface']->getLabel('isFaultFramePlaced') . $this->forms['datathermalface']->getInput('isFaultFramePlaced') 
                    ?>
                    <div class="subelement satisfactionHolder">
                        <?php echo $this->forms['datathermalface']->getLabel('idSatisfactionRank') . $this->forms['datathermalface']->getInput('idSatisfactionRank') ?>
                    </div>    
                   
                </div>
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('idSidePlasterCondition') . $this->forms['datathermalface']->getInput('idSidePlasterCondition') ?>
                    <div class="subelement plasterRipHolder">
                        <?php echo $this->forms['datathermalface']->getLabel('isPlasteForRip') . $this->forms['datathermalface']->getInput('isPlasteForRip') ?> m <sup>2</sup>
                    </div>
                </div>
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('idVerticalCondition') . $this->forms['datathermalface']->getInput('idVerticalCondition') ?>
                
                    <div class="subelement extraInsulationHolder">
                        <?php echo $this->forms['datathermalface']->getLabel('isExtraInsulationNeeded') . $this->forms['datathermalface']->getInput('isExtraInsulationNeeded') ?> m<sup>2</sup>
                    </div>
                </div>
                
                    
               
               
                <?php
                /**
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('verticalComments') . $this->forms['datathermalface']->getInput('verticalComments') ?>
                </div>
                 * *
                 */
                ?>
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('needsScaffold') . $this->forms['datathermalface']->getInput('needsScaffold') ?>
                    <div class="subelement scaffoldMetersHolder" >
                        <?php echo $this->forms['datathermalface']->getLabel('scaffoldMeters') . $this->forms['datathermalface']->getInput('scaffoldMeters') ?> m <sup>2</sup>
                    </div>
                </div>
                
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('isCustomerInformed2') . $this->forms['datathermalface']->getInput('isCustomerInformed2') ?>
                </div>
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('isCustomerInformed4') . $this->forms['datathermalface']->getInput('isCustomerInformed4') ?>
                </div>
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('idSlopeDirection') . ' ' . $this->forms['datathermalface']->getInput('idSlopeDirection')  ?>
                </div>
                
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('isCustomerInformed3') . ' ' . $this->forms['datathermalface']->getInput('isCustomerInformed3')  ?>
                     <div class="subelement rollPlacementTypeHolder">
                        <?php echo $this->forms['datathermalface']->getLabel('idRollPlacementType') . ' ' . $this->forms['datathermalface']->getInput('idRollPlacementType')  ?>
                    </div>
                </div>
               
                
                
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('idFixationMethod') . ' ' . $this->forms['datathermalface']->getInput('idFixationMethod')  ?>
                </div>
                <div class="formelm">
                   <?php echo $this->forms['datathermalface']->getLabel('areMostMarbles') . $this->forms['datathermalface']->getInput('areMostMarbles') ?>
                </div>
                <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('idPadRanks') . $this->forms['datathermalface']->getInput('idPadRanks') ?>
                </div>
                <div class="formelm">
                     <?php echo $this->forms['datathermalface']->getLabel('idBuildingDetails') . $this->forms['datathermalface']->getInput('idBuildingDetails') ?>
                </div>
                <div class="formelm">
                     <?php echo $this->forms['datathermalface']->getLabel('idFaceElements') . $this->forms['datathermalface']->getInput('idFaceElements') ?>
                </div>
                 <div class="formelm">
                    <?php echo $this->forms['datathermalface']->getLabel('idScaffoldings') . $this->forms['datathermalface']->getInput('idScaffoldings') ?>
                </div>

				<hr>
                                <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooter.php' ?>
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
             case 'isFaultFramePlaced' :  
                 if(itm.value == 0) {
                    jQuery('.satisfactionHolder').hide();
                }
                else {
                    jQuery('.satisfactionHolder').show();
                }
                break;
              
            case 'idSidePlasterCondition':
                if(itm.value ==2 || itm.value ==3 )
                    jQuery('.plasterRipHolder').show();
                else
                    jQuery('.plasterRipHolder').hide();
                break;
            case 'idVerticalCondition' :
                if(itm.value == 2 || itm.value ==3) {                    
                    jQuery('.extraInsulationHolder').show();
                    
                }
                else {
                    jQuery('.extraInsulationHolder').hide();
                    
                }
                break;
            case 'needsScaffold' :
                if(itm.value == 0) {
                    jQuery('.scaffoldMetersHolder').hide();
                }
                else {
                    jQuery('.scaffoldMetersHolder').show();
                }
                break;
            case 'isCustomerInformed3' :
                if(itm.value == 0) {
                    jQuery('.rollPlacementTypeHolder').hide();
                }
                else {
                    jQuery('.rollPlacementTypeHolder').show();
                }
                break;
            }
            
            
            
        }
        
        
   </script>