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
   
    <form method="post" action="<?php echo $this->formsActions['datadrybasement'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['datadrybasement']->getInput('id');
            echo $this->forms['datadrybasement']->getInput('idProjectState');
            echo $this->forms['projectstate']->getInput('idProjectStepState');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
             <div class="elg-sections c3">
				<h3><?php echo JText::_('COM_ELGERGON_MEASURES') ?></h3>

                <div class="formelm cols">
                    <div class="col">
                       <?php echo  $this->forms['hypsometry']->getLabel('measurementsadd'), ' ', $this->forms['hypsometry']->getInput('eqmeasurementsadd'), ' ', $this->forms['hypsometry']->getInput('measurementsadd'); ?>
                    </div>
              
                </div>

                <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>

				<div class="formelm">
                                    <?php echo $this->forms['datadrybasement']->getLabel('idInsolationType') . $this->forms['datadrybasement']->getInput('idInsolationType') ?>
                                    <div class="subelement buildingMaterialHolder">
					<?php echo $this->forms['datadrybasement']->getLabel('idBuildingMaterial') . $this->forms['datadrybasement']->getInput('idBuildingMaterial') ?>
                                        <div class="subelement buildingMaterialOtherHolder" >
                                            <?php echo $this->forms['datadrybasement']->getLabel('idBuildingMaterialOther') . $this->forms['datadrybasement']->getInput('idBuildingMaterialOther') ?>
                                        </div>
                                    </div>
                                </div>
				
				
				<div class="formelm">
					<?php echo $this->forms['datadrybasement']->getLabel('opticalArea') . $this->forms['datadrybasement']->getInput('opticalArea') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadrybasement']->getLabel('isThermalStudies') . $this->forms['datadrybasement']->getInput('isThermalStudies') ?>
                                    <div class="subelement thermalOrganisationHolder" >
                                            <?php echo $this->forms['datadrybasement']->getLabel('idThermalOrganisation') . $this->forms['datadrybasement']->getInput('idThermalOrganisation') ?>
                                            <br />
                                            <?php echo $this->forms['datadrybasement']->getLabel('isDelivered') . $this->forms['datadrybasement']->getInput('isDelivered') ?>
                                    </div>
				</div>
				
				<div class="formelm">
					<?php echo $this->forms['datadrybasement']->getLabel('isDigged') . $this->forms['datadrybasement']->getInput('isDigged') ?>
					
                                        <div class="subelement needsMoreDigHolder">
                                            <?php echo $this->forms['datadrybasement']->getLabel('digDepth') . $this->forms['datadrybasement']->getInput('digDepth') ?>
                                            <br />
                                            <?php echo $this->forms['datadrybasement']->getLabel('needsMoreDig') . $this->forms['datadrybasement']->getInput('needsMoreDig') ?>
                                            <div class="subelement moreDepthHolder">
                                                <?php echo $this->forms['datadrybasement']->getLabel('moreDigDepth') . $this->forms['datadrybasement']->getInput('moreDigDepth') ?>
                                            </div>
                                        </div>
				</div>
				
				<div class="formelm">
                                    <?php echo $this->forms['datadrybasement']->getLabel('areMetalsCut') . $this->forms['datadrybasement']->getInput('areMetalsCut') ?>
                                    <div class="subelement areInTubeHolder">
					<?php echo $this->forms['datadrybasement']->getLabel('areInTube') . $this->forms['datadrybasement']->getInput('areInTube') ?>
                                    </div>
                                </div>
				
				<div class="formelm">
					<?php echo $this->forms['datadrybasement']->getLabel('arePlasters') . $this->forms['datadrybasement']->getInput('arePlasters') ?>
				</div>
				<div class="formelm">
                                    <?php echo $this->forms['datadrybasement']->getLabel('isJoint') . $this->forms['datadrybasement']->getInput('isJoint') ?>
                                    <div class="subelement jointDepthHolder" >
                                        <?php echo $this->forms['datadrybasement']->getLabel('jointDepth') . $this->forms['datadrybasement']->getInput('jointDepth') ?>
                                    </div>
                                </div>
				<div class="formelm">
					<?php echo $this->forms['datadrybasement']->getLabel('areJoints') . $this->forms['datadrybasement']->getInput('areJoints') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadrybasement']->getLabel('idConcreteState') . $this->forms['datadrybasement']->getInput('idConcreteState') ?>
                                    <div class="subelement concreteMetersHolder">
					<?php echo $this->forms['datadrybasement']->getLabel('concreteNormMeters') . $this->forms['datadrybasement']->getInput('concreteNormMeters') ?>
                                    </div>
                                </div>
				
				<div class="formelm">
					<?php echo $this->forms['datadrybasement']->getLabel('areTubesTouch') . $this->forms['datadrybasement']->getInput('areTubesTouch') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadrybasement']->getLabel('areSpecialPoints') . $this->forms['datadrybasement']->getInput('areSpecialPoints') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadrybasement']->getLabel('isInLadder') . $this->forms['datadrybasement']->getInput('isInLadder') ?>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datadrybasement']->getLabel('isLevel0Good') . $this->forms['datadrybasement']->getInput('isLevel0Good') ?>
				</div>
				<div class="formelm c3">
				   <hr />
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
             case 'idBuildingMaterial' :  
                 if(itm.value == 6) {
                     jQuery('.buildingMaterialOtherHolder').show();
                }
                else {
                    jQuery('.buildingMaterialOtherHolder').hide();
                }
                break;
             case 'idInsolationType' :  
                 if(itm.value == 2) {
                    jQuery('.buildingMaterialHolder').hide();
                }
                else {
                    jQuery('.buildingMaterialHolder').show();
                }
                break;
            case 'isThermalStudies':
                if(itm.value ==0){
                    jQuery('.thermalOrganisationHolder').hide();
                    
                }
                else {
                    jQuery('.thermalOrganisationHolder').show();
                }
                break;
            case 'isDigged' :
                var f =jQuery('.needsMoreDigHolder');
                if(itm.value == 0) {                    
                    f.hide();
                    f.find('fieldset input#needsMoreDig1').attr('checked', false);
                    f.find('fieldset input#needsMoreDig0').attr('checked', true);
                    f.children('div.moreDepthHolder').hide();
                }
                else {
                    f.show();
                    
                }
                break;
            case 'needsMoreDig' :
                
                if(itm.value == 0) {
                    jQuery('.moreDepthHolder').hide();                    
                }
                else {
                                
                    jQuery('.moreDepthHolder').show();                   
                }
                break;
            case 'isJoint' :
                if(itm.value == 0) {
                    jQuery('.jointDepthHolder').hide();
                }
                else {                    
                    jQuery('.jointDepthHolder').show();
                }
                break; 
                
            case 'idConcreteState' :
                if(itm.value == 1) {
                    jQuery('.concreteMetersHolder').hide();
                }
                else {
                    jQuery('.concreteMetersHolder').show();
                }
                break;  
                 
           case 'areMetalsCut' :
                if(itm.value == 0) {
                    jQuery('.areInTubeHolder').hide();
                }
                else {
                    jQuery('.areInTubeHolder').show();
                }
                break;
                
                
            }     
        }     
   </script>