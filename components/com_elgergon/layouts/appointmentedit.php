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
     <?php require JPATH_COMPONENT_SITE . '/layouts/partprojecthead.php' ; ?>
    <form method="post" action="<?php echo $this->formsActions['projectstate'] ?>" id="adminForm">
  
   <?php  
       
            echo $this->forms['projectstate']->getInput('id');
            echo $this->forms['appointment']->getInput('idProjectStep');
            echo $this->forms['projectstate']->getInput('idProjectState');
            echo $this->forms['appointment']->getInput('idProjectProjectState');
            
            echo JHtml::_('form.token'); 
        ?>
        <input type="hidden" name="edit" value="<?php echo $this->basicData['edit']; ?>" />
        <div class="form">
             <fieldset>
                 <legend><?php echo $this->legend ?></legend>
                 <div class="fomrelm">
                     <?php echo  $this->forms['projectstate']->getLabel('idProjectStepState') . $this->forms['projectstate']->getInput('idProjectStepState') ; ?>
                 </div>
                 <div class="elg-column c2" >
                    <?php if($this->idStep == 1 && $this->basicData['reset'] != 1 && $this->basicData['edit'] != 1 ) : ?>
                        <div class="formelm checkbox" >
                            <input type="radio" name="isNotReallyInterest" value="1" id="isNotReallyInterest" style="margin-bottom:10px;" > <label for="isNotReallyInterest"> <?php echo Jtext::_('COM_ELGERGON_STATE_IS_NOT_CUSTOMER_REALLY_INTEREST'); ?></label>
                        </div>
                    <?php elseif( ($this->idStep == 2 || $this->idStep == 5 )  && $this->basicData['reset'] != 1 && $this->basicData['edit'] != 1 ) : ?>
                    <div class="formelm multiple-check-horizontal" >
                        <input type="radio" name="isNotReallyInterest" value="1" id="isNotReallyInterest1" style="margin-bottom:5px;" style="margin-bottom:10px;" > <label for="isNotReallyInterest1"> <?php echo Jtext::_('COM_ELGERGON_STATE_IS_NOT_CUSTOMER_REALLY_INTEREST'); ?></label>
                        <br />
                        <input type="radio" name="isNotReallyInterest" value="2" id="isNotReallyInterest2" style="margin-bottom:10px;" > <label for="isNotReallyInterest2"> <?php echo Jtext::_('COM_ELGERGON_SUSPEND_ONLY'); ?></label>
                    </div>
                   
                     <?php elseif($this->idStep == 3 && $this->basicData['edit'] != 1): ?>
                     <div class="formelm multiple-check-horizontal" >
                        <?php echo $this->forms['appointment']->getInput('isSimpleDeliver') . $this->forms['appointment']->getLabel('isSimpleDeliver') ?>
                    </div>
                   
                    <?php endif; 
                       if( in_array(17, JFactory::getUser() ->getAuthorisedGroups()) ): ?>
                        <div class="fomrelm">
                            <?php echo  $this -> forms['appointment'] -> getLabel('idSalesMan') . $this -> forms['appointment'] -> getInput('idSalesMan') ; ?>
                        </div>
                    <?php endif; ?>
                     
                 </div>
                 <br />
                 <div class="clearfix" >&nbsp;</div>
                 
                 <div class="elg-column fi" >                    
                    <label>
                        <?php
                            if($this->idStep == 12) :
                                echo JText::_('COM_ELGERGON_DATE_CONTRACT_SIGN');
                            else :
                                echo JText::_('COM_ELGERGON_DATE');
                            endif;
                            ?>
                    </label>
                    <div class="input-append date" id="stateDate"  data-date-format="dd/mm/yyyy  hh:ii">
                        <input class="span2" size="16" type="text" name="stateDate" value="<?php echo $this->stateDate ?>" readonly="readonly" >
                        <span class="add-on"><i class="icon-calendar"></i></span>
                    </div>
                 </div>
                 <div class="clearfix" >&nbsp</div>
                   <div class="elg-column" >
                    <div class="formelm c2" >
                       <?php echo $this->forms['projectstate']->getLabel('stateComments') . $this->forms['projectstate']->getInput('stateComments') ?>
                    </div>
                 </div>
            </fieldset>
            <div class="clearfix" >&nbsp</div>
            <?php 
                $htmlIndex = 0;
                require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php';
            ?>  
        </div>           
    </form>
    <div class="clearfix">&nbsp;</div>
    <?php
        if($this -> idStep == 4 || $this -> idStep == 5):
            include JPATH_COMPONENT_SITE . '/layouts/proposalsrotmpl.php';
        endif;
    ?>
    <?php if ( in_array(13, JFactory::getUser() -> groups) || in_array(12, JFactory::getUser() -> groups) ) : ?>
    <div class="right" >
        <?php require JPATH_COMPONENT_SITE . '/common/html/deleteitembutton.php'?>
    </div>
    <?php endif; ?>
</div>
<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>   
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>   
<script type="text/javascript">
             var sD= jQuery('#stateDate').datetimepicker(
                {
                   todayHighlight: true,
                   language: 'el',
                   minuteStep: 15,
                   autoclose: true
                   
                   
                });
</script>