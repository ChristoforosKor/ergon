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
    
    <form method="post" action="<?php echo $this->formsActions['datalamp'] ?>" id="frmLampEdit">
        <?php  
       
            echo $this->forms['datalamp']->getInput('id');
            echo $this->forms['datalamp']->getInput('idProjectState');
            ?>
        <div style="display:none">
        <?php
            echo $this->forms['projectstate']->getInput('idProjectStepState');
        ?>
        </div>
        <?php
            echo JHtml::_('form.token'); 
        ?>
       
        <div class="form" id="lampForm">
            <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
            <div class="row">
                <div class="col-md-3">
                    <?php echo $this -> forms['datalamp'] -> getLabel('wattCost'), ' ', $this -> forms['datalamp'] -> getInput('wattCost'); ?>
                </div>
                <div class="col-md-3">
                    <?php echo $this -> forms['datalamp'] -> getLabel('idPowerCompany'), ' ', $this -> forms['datalamp'] -> getInput('idPowerCompany'); ?>
                </div>
                 <div class="col-md-3">
                    <?php echo $this -> forms['datalamp'] -> getLabel('idPowerType'), ' ', $this->forms['datalamp'] -> getInput('idPowerType'); ?>
                </div>
                 <div class="col-md-3 " id="merchantTypeHolder" style="display:none">
                    <?php echo $this -> forms['datalamp'] -> getLabel('idMerchantType'), ' ', $this->forms['datalamp'] -> getInput('idMerchantType'); ?>
                </div>
            </div>
             <hr />
            <div id="lampData"></div>    
            <hr class="clearfix"/>
            <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooter.php' ?>
            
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
<script type="application/javascript" src="media/com_elgergon/js/select2.min.js" ></script>
<script type="text/javascript" type="text/javacript" src="media/com_elgergon/js/lamp.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>   
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>   
<script type="text/javascript">
      jQuery("#frmLampEdit").validationEngine();  
</script>
