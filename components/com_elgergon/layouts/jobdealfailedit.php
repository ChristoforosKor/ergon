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
            echo $this->forms['jobdeal']->getInput('idPayment');
            echo $this->forms['jobdeal']->getInput('isNotSuccess');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            
             <div class="elg-sections " >
                 <fieldset>
                     <legend><?php echo JText::_('COM_ELGERGON_IS_ΝΟΤ_SUCCESS') ?></legend>
                     <div class="cols" >
                        
                       <div class="formelm" >
                            <label><?php echo JText::_('COM_ELGERGON_DATE') ?></label>
                            <div class="input-append date" id="stateDate"  data-date-format="dd/mm/yyyy  hh:ii">
                                <input class="span2" size="16" type="text" name="stateDate" value="<?php echo date('d/m/Y H:i') ?>" readonly="readonly" >
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
                        <div class="formelm" >
                            <?php echo $this->forms['jobdeal']->getLabel('competitor') . $this->forms['jobdeal']->getInput('competitor') ?>
                        </div>
                        <div class="formelm c3">
                            <?php 
                               echo $this->forms['jobdeal']->getLabel('comments') . $this->forms['jobdeal']->getInput('comments') 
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
    jQuery(document).ready(function(){
        var sD= jQuery('#stateDate').datetimepicker(
                {
                   todayHighlight: true,
                   language: 'el',
                   minuteStep: 30
                   
                   
                });
       });
</script>