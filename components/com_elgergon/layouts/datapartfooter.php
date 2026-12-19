<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Next step partial layout fof forms in technician data step.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */ 
 $style1 ="display:none";
 $style2 ="display:none";
 $style3 ="display:none";
 
 switch($this->forms['datafooter']->getValue('idNextStep', null, ''))
 {
     case "3" : 
         $style1 = "";
         $this->forms['datafooter']->setValue('idAppointmentType', null, 4);
         break;
     case "4" : 
         $style2 = "";
         $this->forms['datafooter']->setValue('idAppointmentType', null, 4);
         break;
    case "8" : 
         $style3 = "";
         $this->forms['datafooter']->setValue('idAppointmentType', null, 4);
         break;
         
 }

 ?>

<div id="dataFooterEdit"  >
    <div class="formelm" <?php echo ( isset( $this -> dataPartFooterStyle) ? ' style="' . $this -> dataPartFooterStyle . '"' : '' );  ?>>
        <?php echo $this->forms['datafooter']->getLabel('idNextStep') . $this->forms['datafooter']->getInput('idNextStep'); ?>
    </div>
    <div id="appointmentDetailsHolder" style="<?php echo $style1; ?>" >
        <div class="formelm">
            <?php echo $this->forms['datafooter']->getLabel('idAppointmentType') . $this->forms['datafooter']->getInput('idAppointmentType'); ?>
        </div>
        <div class="formelm">
            <?php echo $this->forms['datafooter']->getLabel('appointmentDate') ?>
            <div class="input-append date" id="appointmentDate"  data-date-format="dd/mm/yyyy  hh:ii">
                <?php echo $this->forms['datafooter']->getInput('appointmentDate'); ?>
                <span class="add-on"><i class="icon-calendar"></i></span>
            </div>


        </div>

        <div class="formelm">
            `<?php echo $this->forms['datafooter']->getLabel('appointmentDateTo') ?>
            <div class="input-append date" id="appointmentDateTo"  data-date-format="dd/mm/yyyy  hh:ii">
                <?php echo $this->forms['datafooter']->getInput('appointmentDateTo'); ?>
                <span class="add-on"><i class="icon-calendar"></i></span>
            </div>
        </div>

    </div>
    <div id="dataFooterEmaiSend" style="<?php echo $style2; ?>" >
        <div class="formElm">
          <?php echo $this->forms['datafooter']->getLabel('sendMail') . $this->forms['datafooter']->getInput('sendMail'); ?>
        </div>
        <div class="formElm"  >
          <?php echo $this->forms['datafooter']->getLabel('sendFax') . $this->forms['datafooter']->getInput('sendFax'); ?>
        </div>
    </div>
    <div id="dataFooterCourier"   style="<?php echo $style3; ?>"  >
        <?php echo $this->forms['datafooter']->getLabel('sendAddress') . $this->forms['datafooter']->getInput('sendAddress'); ?>
    </div>
<?php 
  
   //if($this->forms['datafooter']->getValue('idNextStep', null, 0) == 0  ) : ?>
    <div class="formelm no-print hidden-print" >
        <?php echo $this->forms['datafooter']->getLabel('stateComments') . $this -> forms['projectstate'] -> getInput('stateComments'); /*nl2br( $this->forms['projectstate']->getInput('stateComments') )*/; ?>
    </div>
<?php // endif; ?>

    <script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>   
    <script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>  

    <script type="text/javascript">
            jQuery(document).ready(function(){
                var sD= jQuery('#appointmentDate').datetimepicker(
                    {
                       todayHighlight: true,
                       language: 'el',
                       minuteStep: 15,
                       autoclose: true
                    });
               var sD= jQuery('#appointmentDateTo').datetimepicker(
                    {
                        todayHighlight: true,
                        language: 'el',
                        minuteStep: 15,
                        autoclose: true
                    });

        });
        jQuery('#idNextStep').change(nextStepChange);

        function nextStepChange() {
            if (jQuery('#idNextStep').val() == 3) {
                jQuery('#appointmentDetailsHolder').show();
                jQuery('#dataFooterEmaiSend').hide();
                jQuery('#dataFooterCourier').hide();
            }
            else if(jQuery('#idNextStep').val() == 4) {
                jQuery('#appointmentDetailsHolder').hide();
                jQuery('#dataFooterEmaiSend').show();
                jQuery('#dataFooterCourier').hide();
                jQuery('#idAppointmentType').val(4);
            }
            else if(jQuery('#idNextStep').val() == 8) {
                jQuery('#appointmentDetailsHolder').hide();
                jQuery('#dataFooterEmaiSend').hide();
                jQuery('#dataFooterCourier').show();
                jQuery('#idAppointmentType').val(4);
            }
            else {
                jQuery('#appointmentDetailsHolder').hide();
                jQuery('#dataFooterEmaiSend').hide();
                jQuery('#dataFooterCourier').hide();
                jQuery('#idAppointmentType').val(4);
            }
            
        }

    </script>

</div>