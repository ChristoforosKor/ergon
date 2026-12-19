<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Customer edit form layout.
  * @package e-logism.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
?>

<div class="elg">
    
    <form method="post" action="<?php echo $this->formsActions['datagutter'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['datagutter']->getInput('id');
            echo $this->forms['datagutter']->getInput('idProjectState');
            echo $this->forms['projectstate']->getInput('idProjectStepState');
            
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
             <div class="elg-sections c3">
                <h3><?php echo JText::_('COM_ELGERGON_MEASURES') ?></h3>
				
                <div class="formelm cols">
                    <div class="col">
                       <?php echo  $this->forms['hypsometry']->getLabel('measurements'), ' ', $this->forms['hypsometry']->getInput('eqmeasurements'), ' ', $this->forms['hypsometry']->getInput('measurements'); ?>
                    </div>
                    <div class="col">
                       <?php echo  $this->forms['hypsometry']->getLabel('downloadMeters'), ' ', $this->forms['hypsometry']->getInput('eqdownloadMeters'), ' ', $this->forms['hypsometry']->getInput('downloadMeters') ?>
                    </div>
                    <?php  /**
                    <div class="col">
                        <div class="formelm">
                                <?php echo  $this->forms['datagutter']->getLabel('buildingHeight') . $this->forms['datagutter']->getInput('buildingHeight') ?>
                        </div>
                        <div class="formelm">
                                <?php echo  $this->forms['datagutter']->getLabel('grateMeters') . $this->forms['datagutter']->getInput('grateMeters') ?>
                        </div>
                     * 
                     */?>
                </div>
                <div class="formelm cols">
                    <div class="col">
                       <?php echo  $this->forms['hypsometry']->getLabel('corners'),' ', $this->forms['hypsometry']->getInput('eqcorners'), ' ', $this->forms['hypsometry']->getInput('corners'); ?>
                    </div>
                    <div class="col">
                       <?php echo  $this->forms['hypsometry']->getLabel('corners45'), ' ', $this->forms['hypsometry']->getInput('eqcorners45'), ' ', $this->forms['hypsometry']->getInput('corners45'); ?>
                    </div>
                </div>

                <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>

				<div class="formelm">
                    <?php echo $this->forms['datagutter']->getLabel('opticalArea') . $this->forms['datagutter']->getInput('opticalArea') ?>
                </div>
				<div class="formelm">
                                    <?php echo $this->forms['datagutter']->getLabel('needsScaffolding') . $this->forms['datagutter']->getInput('needsScaffolding') ?>
                                    <div class="subelement" id="scaffoldMetersHolder">
					<?php echo $this->forms['datagutter']->getLabel('scaffoldingSize') . $this->forms['datagutter']->getInput('scaffoldingSize') ?>
                                    </div>
				</div>
				<div class="formelm">
					<?php echo $this->forms['datagutter']->getLabel('needsDownloads') . $this->forms['datagutter']->getInput('needsDownloads') ?>
                                    <div class="subelement" id="downladDataHolder">
					<?php echo $this->forms['datagutter']->getLabel('downloadPieces') . $this->forms['datagutter']->getInput('downloadPieces') ?>
					
                                    </div>
				</div>
				<div class="formelm combo c2">
                                    <?php echo $this->forms['datagutter']->getLabel('needsOldRip') . $this->forms['datagutter']->getInput('needsOldRip') ?>
                                    <div class="subelement" id="idBraceholder">
                                        <?php echo $this->forms['datagutter']->getLabel('idBrace') . $this->forms['datagutter']->getInput('idBrace') ?>
                                        <div class="subelement" id="idBraceOtherHolder">
                                            <?php echo $this->forms['datagutter']->getLabel('idBraceOther') . $this->forms['datagutter']->getInput('idBraceOther') ?>
                                        </div>
                                    </div>
                                </div>
				<div class="formelm">
                                    <?php echo $this->forms['datagutter']->getLabel('areTilesGood') . $this->forms['datagutter']->getInput('areTilesGood') ?>
                                </div>
				<div class="formelm">
                                    <?php echo $this->forms['datagutter']->getLabel('idSlopeEnough') . $this->forms['datagutter']->getInput('idSlopeEnough') ?>
                                </div>
				<div class="formelm">
                                    <?php echo $this->forms['datagutter']->getLabel('areDereWaters') . $this->forms['datagutter']->getInput('areDereWaters') ?>
                                    <div class="subelement" id="idDereHolder" >
                                        <?php echo $this->forms['datagutter']->getInput('idDereOptions') ?>
                                    </div>
                                </div>
                                <div class="formelm">
                                    <?php echo $this->forms['datagutter']->getLabel('idGutterFutureProblems') . $this->forms['datagutter']->getInput('idGutterFutureProblems') ?>
                                    <div class="subelement" id="futureProblemOtherHolder">
                                        <?php echo $this->forms['datagutter']->getLabel('gutterFutureProblemsOther') . $this->forms['datagutter']->getInput('gutterFutureProblemsOther') ?>
                                    </div>
                                </div>
				
				<div class="formelm">
                                    <?php echo $this->forms['datagutter']->getLabel('areExistingObstacles') . $this->forms['datagutter']->getInput('areExistingObstacles') ?>
                                    <div class="subelement" id="idObstaclesHolder">
                                        <?php echo $this->forms['datagutter']->getInput('idGutterObstacle') ?>
                                        <div>
                                            <?php echo $this->forms['datagutter']->getLabel('gutterObstacleOther') . $this->forms['datagutter']->getInput('gutterObstacleOther') ?>
                                        </div>
                                    </div>
                                </div>
				<div class="formelm">
                                    <?php echo $this->forms['datagutter']->getLabel('isMembraneInGutter') . $this->forms['datagutter']->getInput('isMembraneInGutter') ?>
                                </div>

				<hr>
				<?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooter.php' ?>
            </div>
            <script language="javascript" type="text/javascript" src="media/com_elgergon/js/canvaspaint.js"></script>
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
            
            //canvasPainginitialize('customerSignature');
            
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
             case 'needsScaffolding' :  
                 if(itm.value == 0) {
                     father.find('#scaffoldMetersHolder').hide();
                }
                else {
                    father.find('#scaffoldMetersHolder').show();
                }
                break;
             case 'needsDownloads' :  
                 if(itm.value == 0) {
                    father.find('#downladDataHolder').hide();
                }
                else {
                    father.find('#downladDataHolder').show();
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