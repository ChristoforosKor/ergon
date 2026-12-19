<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Data stamped edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  *
  */
?>

<div class="elg">
     <?php require 'partprojecthead.php' ?>

    <form method="post" action="<?php echo $this->formsActions['datapower'] ?>" id="adminForm">
        <?php

            echo $this->forms['datapower']->getInput('id');
            echo $this->forms['datapower']->getInput('idProjectState');
            echo $this->forms['projectstate']->getInput('idProjectStepState');
            echo JHtml::_('form.token');
        ?>
        <div class="form">
            <div class="row" >
                <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA') ?></h3>
                <div class="col-xs-12">
                    <div class="form-group">
                        <?php echo $this->forms['datapower']->getLabel('provider_id') . $this->forms['datapower']->getInput('provider_id') ?>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6">
                    <div class="form-group">
                        <?php echo $this->forms['datapower']->getLabel('contract_category_id') . $this->forms['datapower']->getInput('contract_category_id') ?>
                    </div>
                </div>
		 <div class="col-xs-12 col-sm-6">
                    <div class="form-group">
                        <?php echo $this->forms['datapower']->getLabel('voltage_id') . $this->forms['datapower']->getInput('voltage_id') ?>
                    </div>
                </div>
              
		<div class="col-xs-12 col-sm-6">
                    <div class="form-group">
                        <?php echo $this->forms['datapower']->getLabel('kwh_cost') 
                            . $this->forms['datapower']->getInput('kwh_cost'); ?>
                    </div>
                </div>
		<div class="col-xs-12 col-sm-6">
                    <div class="form-group">
                        <?php echo $this->forms['datapower']->getLabel('power_cost') 
                            . $this->forms['datapower']->getInput('power_cost'); ?>
                    </div>
                </div>
                <div class="col-xs-12 ">
                    <div class="form-group">
                        <?php echo $this->forms['datapower']->getLabel('guarantee') 
                            . $this->forms['datapower']->getInput('guarantee'); ?>
                    </div>
                </div>
		<div class="col-xs-12 col-sm-6 checkbox">
                    <div class="form-check">
                        <?php echo 
                            $this->forms['datapower']->getInput('has_rest') .' ' . $this->forms['datapower']->getLabel('has_rest') ; ?>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6" >
                    <div class="form-check checkbox">
                        <?php echo $this->forms['datapower']->getInput('has_settlement')  . $this->forms['datapower']->getLabel('has_settlement'); ?>
                    </div>
                </div>	
            </div>
            <div class="row" >

				<hr>

				<div class="formelm">
                                     <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooter.php' ?>	
   				</div>
            </div>
            <div class="row">
            
                <?php
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?>
            </div>

        </div>

    </form>
     <div class="right" >
        <?php // require JPATH_COMPONENT_SITE . '/common/html/deleteitembutton.php'?>
    </div>


</div>

<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>   
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script> 
