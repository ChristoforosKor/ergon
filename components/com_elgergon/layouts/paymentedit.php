<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
defined('_JEXEC') or die('Restricted access');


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

    <form method="post" action="index.php?option=com_elgergon&controller=paymenteditsave" id="paymentForm">

        <?php
        echo $this->forms['payment']->getInput('id');
        echo $this->forms['payment']->getInput('idJobDeal');

        echo JHtml::_('form.token');
        ?>
        <div class="form">

            <div class="elg-sections" >
                <fieldset>
                    <legend>
                        <?php
                        if ($this->forms['payment']->getValue('idJobDeal', 0) == 0 || $this->forms['payment']->getValue('idPaymentType', 0) == 1) :
                            echo  '<span id="payTypeTitle">', JText::_('COM_ELGERGON_ADVANCE'), '</span> ', $this->data->proposalTitle;
                        elseif ($this->forms['payment']->getValue('idPaymentType', 0) == 2):
                            echo '<span id="payTypeTitle">', JText::_('COM_ELGERGON_PAYMENT_ENANTI'), '</span> ', $this->data->proposalTitle;
                        elseif ($this->forms['payment']->getValue('idPaymentType', 0) == 3):
                            echo '<span id="payTypeTitle">', JText::_('COM_ELGERGON_PAYMENT_EXOFLISI'), '</span> ', $this->data->proposalTitle;
                        else:
                            echo '<span id="payTypeTitle">', JText::_('COM_ELGERGON_PROJECT_PAYMENT'), '</span> ', $this->data->proposalTitle;
                        endif;
                        ?>

                    </legend>

                    <div class=" formelm cols" >
                        <div class="formelm" >
                            <label><?php echo JText::_('COM_ELGERGON_DATE') ?></label>
                            <div class="input-append date" id="paymentDate"  data-date-format="dd /mm /yyyy  ">
                                <input class="span2" size="16" type="text" name="paymentDate" value="<?php echo date('d /m /Y') ?>" readonly="readonly" >
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div>

                        <div class="paymentform" >
                            <div class="formelm">
                                <?php echo $this->forms['payment']->getLabel('idPaymentType') . $this->forms['payment']->getInput('idPaymentType') ?>
                            </div>

                            <div class="formelm" id="paymentOptionContainer">
                                <?php echo $this->forms['payment']->getLabel('idPaymentOption') . $this->forms['payment']->getInput('idPaymentOption') ?>
                            </div>
                            <?php
                            if ($this->forms['payment']->getValue('idPaymentOption') == 2):
                                $style = "";
                            else :
                                $style = "display:none";
                            endif;
                            ?>
                            <div class="formelm" style="<?php echo $style; ?>" id="idPaymentBankContainer">
                                <?php echo $this->forms['payment']->getLabel('idPaymentAttribute') . $this->forms['payment']->getInput('idPaymentAttribute') ?>
                            </div>
                            <?php
                            if ($this->forms['payment']->getValue('idPaymentOption') == 3):
                                $style = "";
                            else :
                                $style = "display:none";
                            endif;
                            $expDateV = $this->forms['payment']->getValue('expireDate');

                            echo commonutils::isValidDateTimeString('y-m-d', $expDateV);
                            if ($expDateV != '') :
                                $expDateV = date(date('d /m /Y', strtotime($expDateV)));
                            endif;
                            ?>

                            <div class="formelm" id="expireDateContainer" style="<?php echo $style; ?>">
                                <label><?php echo JText::_('COM_ELGERGON_PAYMENT_CHECK_EXPIRE_DATE') ?></label>
                                <div class="input-append date" id="expireDate"  data-date-format="dd /mm /yyyy">
                                    <input class="span2" size="16" type="text" name="expireDate" value="<?php echo $expDateV; ?>"  readonly="readonly" >
                                    <span class="add-on"><i class="icon-calendar"></i></span>
                                </div>
                            </div>

                          
                            <div class="formelm" >
                                <?php echo $this->forms['payment']->getLabel('amount') . $this->forms['payment']->getInput('amount') ?>
                            </div>

                        </div>
                        <?php 
                            if ($this->forms['payment']->getValue('idPaymentOption') == 4):
                                $style = "";
                            else :
                                $style = "display:none";
                            endif;
                            ?>
                          
                            <div class="formelm" style="<?php echo $style; ?>" id="installmentsContainer">
                                <?php echo $this->forms['payment']->getLabel('installments') . $this->forms['payment']->getInput('installments') ?>
                            </div>

                        <div class="formelm c3">
                            <?php
                            echo $this->forms['payment']->getLabel('comments') . $this->forms['payment']->getInput('comments');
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
</div>
<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>
<script type="text/javascript">
    jQuery(document).ready(function() {
        var sD = jQuery('#paymentDate').datetimepicker(
                {
                    todayHighlight: true,
                    language: 'el',
                    minuteStep: 30,
                    minView: 2,
                    autoclose: true

                });

        jQuery('#expireDate').datetimepicker(
                {
                    todayHighlight: true,
                    language: 'el',
                    minuteStep: 30,
                    minView: 2,
                    autoclose: true
                });

        jQuery('#idPaymentOption').change(function(event) {

            if (event.target.value == 3) {
                jQuery('#expireDateContainer').show();
                jQuery('#idPaymentBankContainer').hide();
            } else {
                jQuery('#expireDateContainer').hide();
            }

            if (event.target.value == 2) {
                jQuery('#expireDateContainer').hide();
                jQuery('#idPaymentBankContainer').show();
            } else {
                jQuery('#idPaymentBankContainer').hide();
            }
        });
        
        
        document.getElementById('idPaymentType').addEventListener('change', function(){
            if(event.target.value == 4) {
                document.getElementById('installmentsContainer').style.display = 'block';
                document.getElementById('paymentOptionContainer').style.display = 'none';
                document.getElementById('amount').value = elgRemain;
                document.getElementById('installments').value = elgInstallments;
                document.getElementById('paymentOptionContainer').value = 4;
            }
            else {
                document.getElementById('installmentsContainer').style.display = 'none';
                document.getElementById('paymentOptionContainer').style.display = 'block';
                document.getElementById('amount').value = '';
                document.getElementById('installments').value = '';
                document.getElementById('paymentOptionContainer').value = 1;
            }
            document.getElementById('payTypeTitle').textContent = event.target.options[event.target.selectedIndex].innerHTML;
        });
    });
    document.getElementById('paymentForm').addEventListener('submit', function(e){
       
        if(document.getElementById('idPaymentType').value == 4){
            if(document.getElementById('installments').value.replace(/ /g, '') === '') {
               alert('Δεν έχετε συμπληρώσει δόσεις');
               e.preventDefault();
       }    }
    });
</script>