<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 /**
  * Project edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */

?>

<div class="elg">
    <?php  include 'partprojecthead.php'; ?>
 
    <form method="post" action="<?php echo $this->formsActions['implementation'] ?>" id="elgForm">
        <?php 
            echo   $this->forms['implementationpacket']->getInput('idImplementation'); 
            echo   $this->forms['implementation']->getInput('idProjectState'); 
            echo   $this->forms['implementation']->getInput('isComplete'); 
            echo   $this->forms['implementationpacket']->getInput('idPacket'); 
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <fieldset>
                <legend><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_START') ?></legend>
                <div class="elg-column c2" >
                    <div class="formelm">
                        <?php echo $this->forms['implementation']->getLabel('implementationDate') ?>
                        <div class="input-append date" id="implementationDate"  data-date-format="d/m/yyyy">
                            <?php echo $this->forms['implementation']->getInput('implementationDate') ?>
                            <span class="add-on"><i class="icon-calendar"></i></span>
                        </div>
                    </div>
                    <div class="formelm" >
                        <?php echo $this->forms['implementationpacket']->getLabel('departure') ?>
                        <div class="input-append date" id="departure"  data-date-format="d/m/yyyy hh:i">
                            <?php echo $this->forms['implementationpacket']->getInput('departure') ?>
                            <span class="add-on"><i class="icon-calendar"></i></span>
                        </div>
                    </div>
                    <div class="formelm ">
                        <?php echo $this->forms['implementationpacket']->getLabel('vechile') . $this->forms['implementationpacket']->getInput('vechile'); ?>
                    </div>
                    
                    <div class="formelm ">
                        <?php echo $this->forms['implementationpacket']->getLabel('idMoveType') . $this->forms['implementationpacket']->getInput('idMoveType'); ?>
                    </div>
                    <div class="formelm ">
                        <?php echo $this->forms['implementationpacket']->getLabel('idInvoiceType') . $this->forms['implementationpacket']->getInput('idInvoiceType'); ?>
                    </div>
                    <div class="formelm ">
                        <?php echo $this->forms['implementationpacket']->getLabel('kefkod') . $this->forms['implementationpacket']->getInput('kefkod'); ?>
                    </div>
                   
                    <div class="formelm ">
                        <?php echo $this->forms['implementation']->getLabel('stateComments') . $this->forms['implementation']->getInput('stateComments'); ?>
                    </div>
                    
                     <table class="table table-bordered" >
                            <thead>
                                <th>Κωδ.</th>
                                <th><?php echo JText::_('COM_ELGERGON_MATERIAL'); ?></th>
                                <th><?php echo JText::_('COM_ELGERGON_UNIT');?></th>
                               <?php if( in_array(13, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) || in_array(14, JFactory::getApplication()->getUserState("com_elgergon.user_groups"))): ?>
                                <th class="right"><?php echo JText::_('COM_ELGERGON_UNIT_PRICE');?></th>
                                <?php endif;?>
                                <th class="right"><?php echo JText::_('COM_ELGERGON_QUANTITY');?></th>
                            </thead>
                            <tbody>
                        <?php 
                        
                            $TBS = new clsTinyButStrong;
                            if( in_array(13, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) || in_array(14, JFactory::getApplication()->getUserState("com_elgergon.user_groups"))): 
                                $TBS->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/implementationmaterialedit_tmpleconomic.html');
                            else:
                                $TBS->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/implementationmaterialedit_tmpl.html');
                            endif;
                            $data = $this->state->get('materials');
                            $TBS->MergeBlock('blk1', $data);
                            $TBS->Show(TBS_OUTPUT);
                        ?>
                            </tbody>
                        </table>
                </div>           
            </fieldset>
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
<script language="javascript">
jQuery(document).ready(function(){
    var sD2= jQuery('#departure').datetimepicker(
    {
       todayHighlight: true,
       language: 'el',
       startView: 2,
       minuteStep: 15,
       autoclose: true,
       forceParse: true
    });
    
    var sD= jQuery('#implementationDate').datetimepicker(
    {
       todayHighlight: true,
       language: 'el',
       startView: 2,
       minView: 2,
       autoclose: true,
       forceParse: true
    });
    
    jQuery('#departure').blur();
//            .on('changeDate', function(ev){
//        jQuery('#inpDeparture').val(ev.date.getDate() + '/' + (ev.date.getMonth() + 1) + '/' + ev.date.getFullYear());
//       
//    
//    });
            
  
    jQuery("#elgForm").validationEngine();   
});


</script>