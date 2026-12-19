<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Project edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
// require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
  
?>

<div class="elg">
  
     <?php require JPATH_COMPONENT_SITE . '/layouts/personnelsalariesfilters.php'; ?>
    <div class="clearfix">&nbsp;</div>
   
    <form method="post" action="<?php echo $this->commonUrl ."&controller=personnelsalarieseditsave" ?>" id="adminForm">
        <?php 
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <fieldset>
                <legend><?php echo JText::_('COM_ELGERGON_PERSONNEL_PAYMENTS') ?></legend>
                <div class="elg-column c3" >
                    <div class="formelm ">
                         <div class="elg-column">
                            <div class="formelm date-picker">
                                <label><?php echo JText::_('COM_ELGERGON_PAYMENT_DATE') ?></label>
                                <div class="input-append date" id="paymentDate"    data-date-format="dd/mm/yyyy" data-link-format="yyyy-mm-dd" data-link-field="paymentDate" >
                                    <input type="text" readonly="readonly" value="<?php echo CommonUtils::getDateFormated($this->paymentDate); ?>" />
                                    <span class="add-on"><i class="icon-calendar"></i></span>
                                </div>
                                <input type="hidden" value="<?php echo CommonUtils::getDateFormated($this->paymentDate, 'Y-m-d'); ?>" name="paymentDate" id="paymentDate" />
                             </div>
                         </div>
                        <div class="clearfix">&nbsp;</div>
                        
                        <?php 
                            require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
                            $data = $this->state->get('data')->personnel;
                           
                            $TBS = new clsTinyButStrong;
                            $TBS->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/personnelsalariesedit_tmpl.html');
                            
                            $TBS->MergeBlock('b', $data);
                            $TBS->MergeField('l', $this->labels);
                            $TBS->Show(TBS_OUTPUT);
                           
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
    </form>
     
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