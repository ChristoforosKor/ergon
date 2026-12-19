<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Data stamped edit form layout.
  * @package e-logism.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
?>

<div class="elg">
     <?php require 'partprojecthead.php' ?>
    <form method="post" action="<?php echo $this->formsActions['datastamped'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['datastamped']->getInput('id');
            echo $this->forms['datastamped']->getInput('idProjectState');
            echo $this->forms['projectstate']->getInput('idProjectStepState');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
               <?php require_once JPATH_COMPONENT_SITE . '/layouts/datathermalcommonedit.php'; ?>
             <div class="elg-sections c3" >
                <h3><?php echo JText::_('COM_ELGERGON_MEASURES') ?></h3>

                <div class="formelm cols">
                    <div class="col">
                       <?php echo  $this->forms['datastamped']->getLabel('measurementsHypsometries'), ' ', $this->forms['datastamped']->getInput('eqmeasurementsHypsometries'), ' ', $this->forms['datastamped']->getInput('measurementsHypsometries'); ?> 
                    </div>
                    <div class="col">
                       <?php echo  $this->forms['datastamped']->getLabel('moldMeters'), ' ', $this->forms['datastamped']->getInput('eqmoldMeters'), ' ', $this->forms['datastamped']->getInput('moldMeters'); ?>
                    </div>                                        
                </div>
                <div class="formelm cols">
                    <div class="col ">
                       <?php echo  $this->forms['datastamped']->getLabel('areaSM'), ' ', $this->forms['datastamped']->getInput('eqareaSM'), ' ', $this->forms['datastamped']->getInput('areaSM'); ?>
                    </div>
                                       
                </div>

                <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>

		<div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('opticalArea') . $this->forms['datastamped']->getInput('opticalArea') ?>
                    
                </div>
		<div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('madeFromUs') . $this->forms['datastamped']->getInput('madeFromUs') ?>
                    <div class="subelement" id="idExternalPartnerHolder">
                        <?php echo $this->forms['datastamped']->getLabel('idExternalPartner') . $this->forms['datastamped']->getInput('idExternalPartner') ?>
                        <div class="subelement" id="externalPartnerOtherHolder">
                            <?php echo $this->forms['datastamped']->getLabel('externalPartnerOther') . $this->forms['datastamped']->getInput('externalPartnerOther') ?>
                        </div>
                    </div>
                    
                </div>
				
				
				<div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('idFloorType') . $this->forms['datastamped']->getInput('idFloorType') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('isWithPress') . $this->forms['datastamped']->getInput('isWithPress') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('needsStraight') . $this->forms['datastamped']->getInput('needsStraight') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('isNeedConcreteStraight') . $this->forms['datastamped']->getInput('isNeedConcreteStraight') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('concreteNotOver6') . $this->forms['datastamped']->getInput('concreteNotOver6') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('concreteNotOver10') . $this->forms['datastamped']->getInput('concreteNotOver10') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('concreteSideMoisture') . $this->forms['datastamped']->getInput('concreteSideMoisture') ?>
                </div>
				<div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('areObstaclesToCut') . $this->forms['datastamped']->getInput('areObstaclesToCut') ?>
                </div>
                <div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('doorObstacle') . $this->forms['datastamped']->getInput('doorObstacle') ?>
                    <div class="subelement" id="isCustomerInformedHolder">
                        <?php echo $this->forms['datastamped']->getLabel('isCustomerInformed') . $this->forms['datastamped']->getInput('isCustomerInformed') ?>
                    </div>
                </div>
                
                <div class="formelm">
                    <?php echo $this->forms['datastamped']->getLabel('naylonCover') . $this->forms['datastamped']->getInput('naylonCover') ?>
                    <div class="subelement" id="isNaylonCoverInformedHolder">
                        <?php echo $this->forms['datastamped']->getLabel('isNaylonCoverInformed') . $this->forms['datastamped']->getInput('isNaylonCoverInformed') ?>
                    </div>
                </div>
                

				<hr>
				<?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooter.php' ?>
				
            
                <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?>  
			</div>
        </div>
           
    </form>
     <div class="right" >
        <?php //  require JPATH_COMPONENT_SITE . '/common/html/deleteitembutton.php'?>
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
             case 'madeFromUs' :  
                 if(itm.value == 0) {
                     father.find('#idExternalPartnerHolder').show();
                }
                else {
                    father.find('#idExternalPartnerHolder').hide();
                }
                break;
             case 'idExternalPartner' :  
                if(itm.value == 0) {
                    father.find('#externalPartnerOtherHolder').show();
                }
                else {
                    father.find('#externalPartnerOtherHolder').hide();
                }
                break;
            case 'doorObstacle':
                if(itm.value ==0){
                    father.find('#isCustomerInformedHolder').hide();
                    
                }
                else {
                    father.find('#isCustomerInformedHolder').show();
                }
                break;
            case 'naylonCover' :
                if(itm.value ==0){
                    father.find('#isNaylonCoverInformedHolder').hide();
                    
                }
                else {
                    father.find('#isNaylonCoverInformedHolder').show();
                }
                break; 
            }     
        }     
   </script>