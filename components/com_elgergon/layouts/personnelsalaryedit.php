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
    
   
    <form method="post" action="<?php echo $this->formsActions['personnelsalary'] ?>" id="adminForm">
       <?php  
            echo $this->forms['personnelsalary']->getInput('id');
            echo $this->forms['personnelsalary']->getInput('idImplementation');
            echo $this->forms['personnelsalary']->getInput('idProjectState');
            echo $this->forms['personnelsalary']->getInput('idProject');
            echo $this->forms['personnelsalary']->getInput('idExternalPartner');
            echo JHtml::_('form.token');
            
        ?>
        <div class="form">
            <div class="elg-sections" >
                 <fieldset>
                     <legend><?php echo JText::_('COM_ELGERGON_PERSONNEL_PAYMENT'); ?></legend>
                     <div class=" formelm cols" >
                        <div class="paymentform">
                            <div class="formelm">
                                <strong><?php echo JText::_('COM_ELGERGON_PARTNER') . ': ' .  $this->state->get('partnerName') ?></strong>
                            </div>
                              <div class="formelm date-picker">
                                <label><?php echo JText::_('COM_ELGERGON_PAYMENT_DATE') ?></label>
                                <div class="input-append date" id="paymentDateHolder"    data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="paymentDate" >
                                    <input type="text" readonly="readonly" value="<?php echo CommonUtils::getDateFormated($this->forms['personnelsalary']->getValue('paymentDate'), 'd/m/Y'); ?>" />
                                    <span class="add-on"><i class="icon-calendar"></i></span>
                                </div>
                                <input type="hidden" value="<?php echo CommonUtils::getDateFormated($this->forms['personnelsalary']->getValue('paymentDate'), 'Y-m-d'); ?>" name="paymentDate" id="paymentDate" />
                             </div>
                            
                            <div class="formelm">
                                <?php echo $this->forms['personnelsalary']->getLabel('dayCost') . $this->forms['personnelsalary']->getInput('dayCost')  ?>
                            </div>
                            <div class="formelm">
                                <?php echo $this->forms['personnelsalary']->getLabel('overPay') . $this->forms['personnelsalary']->getInput('overPay')  ?>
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
     <div class="right">
        <?php require JPATH_COMPONENT_SITE . '/common/html/deleteitembutton.php'?>
    </div>         
</div>
<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>
<script type="text/javascript">
    jQuery(document).ready(function(){
        
        jQuery('.date-picker .date').datetimepicker(
        {
           todayHighlight: true,
           language: 'el',
           startView: 2,
           minView: 2,
           autoclose: true,
           forceParse: 0
        });
});
</script>