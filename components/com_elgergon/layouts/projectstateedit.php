<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Customer edit form layout.
  * @package e-logism.ergon.
  * @subpackage site.layouts.
  * @author Christoforos J. Korifidis.
  * 
  * @version 1.0
  */
?>

<div class="elg">
    
    <form method="post" action="<?php echo $this->formsActions['projectstate'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['projectstate']->getInput('id');
            echo $this->forms['projectstate']->getInput('idProjectStep');
            echo $this->forms['projectstate']->getInput('idProjectState');
            
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
             <fieldset class="c2">
                 <legend><?php echo $this->legend ?></legend>
                 <div class="elg-column c2" >
                    <?php if($this->idStep < 3) : ?>
                    <div class="formelm multiple-check-horizontal" >
                        <?php echo $this->forms['projectstate']->getInput('isNotReallyInterest') . $this->forms['projectstate']->getLabel('isNotReallyInterest') ?>
                    </div>
                     <?php elseif($this->idStep == 4): ?>
                     <div class="formelm multiple-check-horizontal" >
                        <?php echo $this->forms['projectstate']->getInput('isSimpleDeliver') . $this->forms['projectstate']->getLabel('isSimpleDeliver') ?>
                    </div>
                    <?php endif; ?>
                 </div>
                 <div class="clearfix" >&nbsp</div>
                 
                
                  <div class="elg-column fi" >
                    
                        <label><?php echo JText::_('COM_ELGERGON_DATE') ?></label>
                        <div class="input-append date" id="stateDate"  data-date-format="dd/mm/yyyy  hh:ii">
                                <input class="span2" size="16" type="text" name="stateDate" value="<?php echo date('d/m/Y H:i') ?>" readonly="readonly" >
                                <span class="add-on"><i class="icon-calendar"></i></span>
                        </div>
                 </div>
                  <!-- div class="elg-column hide" >
                    <div class="formelm" >
                       < ?php //echo $this->forms['appointment']->getLabel('appointmentDateRecorded') . $this->forms['appointment']->getInput('appointmentDateRecorded') ?>
                    </div>
                 </div -->
                 <div class="clearfix" >&nbsp</div>
                   <div class="elg-column" >
                    <div class="formelm c2" >
                       <?php echo $this->forms['projectstate']->getLabel('stateComments') . $this->forms['projectstate']->getInput('stateComments') ?>
                    </div>
                 </div>
            </fieldset>
            <?php
            /**
            <fieldset class="c2">
                <div class="elg-column c2" >
                    <legend><?php echo JText::_('COM_ELGERGON_PHONE_DATA') ?></legend>
                    <div class="formelm" >
                         <?php echo $this->forms['call']->getLabel('callDate') . $this->forms['call']->getInput('callDate') ?> 
                    </div>
                    <div class="formelm" >
                        <?php echo $this->forms['call']->getLabel('callNumber') . $this->forms['call']->getInput('callNumber') ?> 
                    </div>
                    <div class="formelm" >
                        <?php echo $this->forms['call']->getLabel('callDuration') . $this->forms['call']->getInput('callDuration') . ' ' . JText::_('COM_ELGERGON_MINUTES')?> 
                    </div>
                </div>
            </fieldset>
             * **/
             ?>
            <div class="clearfix" >&nbsp</div>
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
                   minuteStep: 30
                   
                   
                });
</script>