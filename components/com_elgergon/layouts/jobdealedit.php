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
   
    <form method="post" action="<?php echo $this->formsActions['jobdeal'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['jobdeal']->getInput('id');
            echo $this->forms['jobdeal']->getInput('idProjectState');
            echo $this->forms['jobdeal']->getInput('idProject');
            echo $this->forms['jobdeal']->getInput('isNotSuccess');   
            echo $this->forms['jobdeal']->getInput('idProposal'); 
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            
             <div class="elg-sections " >
                 <fieldset>
                     <legend><?php echo JText::_('COM_ELGERGON_DEAL_COMPLETED') ?></legend>
                     <div class="cols" >
                        
                        <div class="formelm" >
                            <?php echo $this->forms['jobdeal']->getLabel('stateDate'); ?>
                            <div class="input-append date" id="stateDate"  data-date-format="dd /mm /yyyy">
                                <?php echo $this->forms['jobdeal']->getInput('stateDate'); ?>
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
                        <?php   
                            if($this->forms['jobdeal']->getValue('isNotSuccess') == 0) {
                               $className ='';
                            }
                            else
                            {
                                $className ='hidden';
                                
                            }
                            ?>
                        
                             <div class="paymentform  <?php echo $className ?> " id="advanceContainer" >
                                <div class="col-md-6">
                                    <div class="formelm">
                                        <?php echo $this->forms['jobdeal']->getLabel('initCost') . $this->forms['jobdeal']->getInput('initCost');  ?>
                                    </div>
                                    <div class="formelm">
                                        <?php echo $this->forms['jobdeal']->getLabel('discount') . $this->forms['jobdeal']->getInput('discount');  ?>
                                    </div>
                                    <div class="formelm">
                                        <?php echo $this->forms['jobdeal']->getLabel('cost') . $this->forms['jobdeal']->getInput('cost')  ?>
                                    </div>
                                    <div class="formelm">
                                        <?php echo $this->forms['jobdeal']->getLabel('costvat') . $this->forms['jobdeal']->getInput('costvat')  ?>
                                    </div>                      
                                    <div class="formelm" >
                                        <?php echo $this->forms['jobdeal']->getLabel('insuranceCost') . $this->forms['jobdeal']->getInput('insuranceCost') ?>
                                    </div>
                                    <div class="formelm" >
                                        <?php echo $this->forms['jobdeal']->getLabel('kefkod') . $this->forms['jobdeal']->getInput('kefkod') ?>
                                    </div>
                                </div>
                                <div class="col-md-6" >
                                    <div class="formelm" >
                                        <?php echo $this->forms['jobdeal']->getLabel('commission') . $this->forms['jobdeal']->getInput('commission') ?>
                                    </div>
                                    <div class="formelm" >
                                        <?php echo $this->forms['jobdeal']->getLabel('extraFee') . $this->forms['jobdeal']->getInput('extraFee') ?>
                                    </div>
                                    <div class="formem checkbox">
                                        <?php echo $this -> forms['jobdeal'] -> getInput('isExtraFeeSplitable') . $this -> forms['jobdeal'] -> getLabel('isExtraFeeSplitable')?>
                                    </div>
                                    <div class="formelm" >
                                        <?php echo $this -> forms['jobdeal'] -> getLabel('percentSalary') . $this -> forms['jobdeal'] -> getInput('percentSalary') ?>
                                    </div>
                                </div>
                             </div>
                        
                         <?php   
                            if($this->forms['jobdeal']->getValue('isNotSuccess') == 1) {
                                $className ='';
                            }
                            else 
                            {
                                $className ='hidden';
                                 
                            }
                            ?>
                        <div class="formelm <?php echo $className ?>"  id="competitorContainer"  >
                            <?php echo $this->forms['jobdeal']->getLabel('competitor') . $this->forms['jobdeal']->getInput('competitor') ?>
                        </div>
                        <div class="formelm c3">
                            <?php 
                               echo $this->forms['jobdeal']->getLabel('stateComments') . $this->forms['jobdeal']->getInput('stateComments') 
                            ?>
                        </div>
                   </div>
                </fieldset>
            </div>
            <div class="clearfix">&nbsp;</div>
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
<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>   
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>   
<script type="text/javascript">
    
        
        var sD= jQuery('#stateDate').datetimepicker(
                {
                   todayHighlight: true,
                   language: 'el',
                   minuteStep: 30,
                   minView: 2
                   
                });
        
        jQuery('#expireDate').datetimepicker(
        {
                   todayHighlight: true,
                   language: 'el',
                   minuteStep: 30
        });
        
        jQuery('#idPaymentOption').change(function(event){
               
                if(event.target.value == 3) {
                   jQuery('#expireDateContainer').show();
                   jQuery('#idPaymentBankContainer').hide();
                } else {
                   jQuery('#expireDateContainer').hide();
                }
                
                if(event.target.value == 2) {
                   jQuery('#expireDateContainer').hide();
                   jQuery('#idPaymentBankContainer').show();
                } else {
                    jQuery('#idPaymentBankContainer').hide();
                }
               
               
                   
        });
        
        document.getElementById('initCost').addEventListener('change', calculateFinalCost);
        document.getElementById('discount').addEventListener('change', calculateFinalCost);
        function calculateFinalCost() {
            var disc = document.getElementById('discount').value.split(/ /g, '');
            if(disc == '') disc = 0;
            document.getElementById('cost').value = (document.getElementById('initCost').value * ( 1 - ( document.getElementById('discount').value / 100 ) ) ) .toFixed(2);
        }
        
        calculateFinalCost();
        
   
        
        
</script>