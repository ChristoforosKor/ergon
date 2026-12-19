<?php
/*------------------------------------------------------------------------
# com_elgalocrm - e-logism's project managment
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
defined('_JEXEC') or die('Restricted access');



 JText::script('COM_ELG_ID');
 JText::script('COM_ELGERGON_ENERGYINSPECTOR_SHORT');
 JText::script('COM_ELGERGON_ADDRESS');
 JText::script('COM_ELGERGON_COMMUNICATION');
 JText::script('COM_ELGERGON_SELECT_ENERGY_INSPECTOR');
 
 $this->forms['projectstate']->setFieldAttribute('stateComments', 'class', 'validate[required]');
 
$user = JFactory::getUser();

//if not a manager then the idUser must be the user logged itself
if ( !in_array(12, $user -> getAuthorisedGroups())): 
    $this -> forms['project'] -> setFieldAttribute('idUserCreated', 'type', 'hidden');    
endif;
$this -> forms['project'] -> setValue( 'idUserCreated', null, $user -> id );
?>

<fieldset>
        <?php
           echo $this->forms['project']->getInput('id');
           echo $this->forms['project']->getInput('idCustomer');
           echo JHtml::_('form.token');
       ?>
       <legend><?php echo JText::_('COM_ELGERGON_PROJECT_DATA'); ?></legend>
     
            <div class="formelm dropdown" >
               <?php  echo $this->forms['project']->getLabel('idUserCreated') . $this->forms['project']->getInput('idUserCreated')  ?>
            </div>
           <div class="formelm" >
               
              <?php 

                        echo $this->forms['project']->getLabel('idProjectType') . $this->forms['project']->getInput('idProjectType') 
                
              ?>
           </div>
            <div class="formelm" >
              <?php echo $this->forms['project']->getLabel('idProjectCounty') . $this->forms['project']->getInput('idProjectCounty') ?>
           </div>
            <div class="formelm" >
                <label for="idMunicipalityProject"><?php echo JText::_('COM_ELGERGON_PROJECT_CITY') ?></label>
                <select id="idMunicipalityProject" name="idMunicipalityProject"></select>
            </div>
            <div class="formelm" >
                <?php echo $this->forms['project']->getLabel('projectAddress') . $this->forms['project']->getInput('projectAddress') ?>
            </div>            
            <div class="formelm" >
                <?php echo $this->forms['project']->getLabel('idProjectMechanic') . $this->forms['project']->getInput('idProjectMechanic') ?>
            </div>
            <div class="formelm" >
                <?php echo $this->forms['project']->getLabel('idProjectBuilder') . $this->forms['project']->getInput('idProjectBuilder') ?>
            </div>
            <div class="formelm" >
                 <?php echo $this->forms['project']->getLabel('idProjectTileRoofMan') . $this->forms['project']->getInput('idProjectTileRoofMan') ?>
            </div>
            <div class="formelm" >
                 <?php echo $this->forms['project']->getLabel('idProjectPlateMan') . $this->forms['project']->getInput('idProjectPlateMan') ?>
            </div>
            <div class="formelm" >
                <?php echo $this->forms['project']->getLabel('idCustomerInterest') . $this->forms['project']->getInput('idCustomerInterest') ?>
            </div>
            <div class="formelm">
              <?php echo $this->forms['project']->getLabel('idFinancialProgram') . $this->forms['project']->getInput('idFinancialProgram') ?>
            </div>
            <div id="financialData" <?php echo $this->financialClass; ?> >
                <div>
                    <?php echo  $this -> forms['project'] -> getLabel('financial_id_1') .  $this -> forms['project'] -> getInput('financial_id_1'); ?>
                </div>
                  <div class="formelm">
                    <?php echo $this->forms['project']->getLabel('financial_property_id') .  $this->forms['project']->getInput('financial_property_id'); ?>
                </div>
                <div>
                    <?php echo  $this -> forms['project'] -> getLabel('financial_id_3') .  $this -> forms['project'] -> getInput('financial_id_3'); ?>
                </div>
                <div>
                    <?php echo  $this -> forms['project'] -> getLabel('financial_id_4') .  $this -> forms['project'] -> getInput('financial_id_4'); ?>
                </div>
                <div>
                    <?php echo  $this -> forms['project'] -> getLabel('financial_id_5') .  $this -> forms['project'] -> getInput('financial_id_5'); ?>
                </div>
                <div>
                    <?php echo  $this -> forms['project'] -> getLabel('financial_id_6') .  $this -> forms['project'] -> getInput('financial_id_6'); ?>
                </div>
                <div>
                    <?php echo  $this -> forms['project'] -> getLabel('financial_id_7') .  $this -> forms['project'] -> getInput('financial_id_7'); ?>
                </div>
                <div>
                    <?php echo  $this -> forms['project'] -> getLabel('financial_id_8') .  $this -> forms['project'] -> getInput('financial_id_8'); ?>
                </div>
                <div class="formelm" id="energyInspectorHolder" style="display:none">
                    <label for="idEnergyInspector"><?php echo JText::_('COM_ELGERGON_ENERGYINSPECTOR') ?></label>
                    <div id="idEnergyInspectorHolder" ><a  role="button" class="btn" data-toggle="modal" id="eiLink"><?php echo JText::_('COM_ELGERGON_SELECT_ENERGY_INSPECTOR') ?></a></div>
                    <input type="hidden" name="idEnergyInspector" id="idEnergyInspector" />
                </div>
                <div>
                    <?php echo  $this -> forms['project'] -> getLabel('financial_id_9') .  $this -> forms['project'] -> getInput('financial_id_9'); ?>
                </div>
                <div class="formelm">
                    <?php echo $this->forms['project']->getLabel('financial_id_11') .  $this->forms['project']->getInput('financial_id_11'); ?>
                </div>
                <div class="formelm extra_11" style="display:none">
                    <?php echo $this->forms['project']->getLabel('financial_property_extra_value_11') .  $this->forms['project']->getInput('financial_property_extra_value_11'); ?>
                </div>
                 <div class="formelm">
                    <?php echo $this->forms['project']->getLabel('financial_id_12') .  $this->forms['project']->getInput('financial_id_12'); ?>
                </div>
                <div class="formelm bank-holder" style="display:none">
                  <?php echo $this->forms['project']->getLabel('idBank') . $this->forms['project']->getInput('idBank') ?>
                </div>
                 <div class="formelm bank-contact-holder" style="display:none"   >
                    <?php echo $this->forms['project']->getLabel('idBankContact') . $this->forms['project']->getInput('idBankContact') ?>
                </div>
                   <div class="formelm">
                    <?php echo $this->forms['project']->getLabel('financial_id_10') .  $this->forms['project']->getInput('financial_id_10'); ?>
                </div>
              
               
                <div class="formelm">
                    <?php echo $this->forms['project']->getLabel('financial_id_13') .  $this->forms['project']->getInput('financial_id_13'); ?>
                </div>
               
                  <div class="formelm">
                    <?php echo $this->forms['project']->getLabel('financial_id_14') .  $this->forms['project']->getInput('financial_id_14'); ?>
                </div>
            </div>
            <?php   if ( in_array( 10, $user -> getAuthorisedGroups() ) ): ?> 
            <div class="formelm" >
              <?php echo $this -> forms['project'] -> getLabel('idSalesMan') . $this -> forms['project'] -> getInput('idSalesMan') ?>
            </div>
            <?php endif; ?>
       
        <?php echo $this->forms['projectstate']->getLabel('idProjectState') . $this->forms['projectstate']->getInput('idProjectState') ?>
       
       
       
</fieldset>
 
<div class="clearfix">&nbsp;</div>
<fieldset>
    
    <legend><?php echo JText::_('COM_ELGERGON_START_PROJECT') ?></legend>
    <?php
        echo $this->forms['projectstate']->getInput('idProjectProjectState');
    ?>
       <div class="formelm">
     
                    <table class="table table-bordered table-condensed" id="days">
                        <tr>
                            <td></td>
                            <td colspan="7">
                                <input type="checkbox"  onclick="selectWeek(this)" /> <?php echo JText::_('COM_ELG_ERGON_SELECT_WEEK'); ?>
                            </td>
                        </tr>
			<tr >   
                                <th></th>
				<th><input type="checkbox"  onclick="selectDay(1, this)" /> Δευτέρα </th>
				<th><input type="checkbox"  onclick="selectDay(2, this)" /> Τρίτη </th>
				<th><input type="checkbox"  onclick="selectDay(3, this)" /> Τετάρτη </th>
				<th><input type="checkbox"  onclick="selectDay(4, this)" /> Πέμπτη </th>
				<th><input type="checkbox"  onclick="selectDay(5, this)" /> Παρασκευή </th>
				<th><input type="checkbox"  onclick="selectDay(6, this)" /> Σάββατο </th>
				<th><input type="checkbox"  onclick="selectDay(7, this)" /> Κυριακή </th>
			</tr>
		   	<tr >
                                <td class="multiple-check" >
                                    <ul id="d0">
                                                
                                            <li><input type="checkbox" id="ch0" value="1,9"  onclick="selectHour(this)" /></li>
                                            <li><input type="checkbox" id="ch1" value="1,11" onclick="selectHour(this)" /></li>
                                            <li><input type="checkbox" id="ch2" value="1,13" onclick="selectHour(this)" /></li>
                                            <li><input type="checkbox" id="ch3" value="1,15" onclick="selectHour(this)" /></li>
                                            <li><input type="checkbox" id="ch4" value="1,15" onclick="selectHour(this)" /></li>
                                            <li><input type="checkbox" id="ch5" value="1,15" onclick="selectHour(this)" /></li>
                                    </ul>
                                </td>
		   		<td class="multiple-check">
					<ul id="d1" >
                                                
                                                <li><label class="checkbox"><input type="checkbox" name="visithours[]" value="1,9"    <?php echo $this->getCheckedVisit("1,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="1,11"  <?php echo $this->getCheckedVisit("1,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="1,13"   <?php echo $this->getCheckedVisit("1,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="1,15"   <?php echo $this->getCheckedVisit("1,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="1,17"   <?php echo $this->getCheckedVisit("1,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="1,19"   <?php echo $this->getCheckedVisit("1,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul id="d2" >
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="2,9"   <?php echo $this->getCheckedVisit("2,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="2,11"   <?php echo $this->getCheckedVisit("2,11", $this->visithours) ?>> 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="2,12"   <?php echo $this->getCheckedVisit("2,12", $this->visithours) ?>> 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="2,15"   <?php echo $this->getCheckedVisit("2,15", $this->visithours) ?>> 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="2,17"   <?php echo $this->getCheckedVisit("2,17", $this->visithours) ?>> 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]" value="2,19"   <?php echo $this->getCheckedVisit("2,19", $this->visithours) ?>> 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul id="d3" >
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="3,9"  <?php echo $this->getCheckedVisit("3,9", $this->visithours) ?>> 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="3,11"  <?php echo $this->getCheckedVisit("3,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="3,13"  <?php echo $this->getCheckedVisit("3,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="3,15"  <?php echo $this->getCheckedVisit("3,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="3,17"  <?php echo $this->getCheckedVisit("3,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"   value="3,19" <?php echo $this->getCheckedVisit("3,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul id="d4" >
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"   value="4,9" <?php echo $this->getCheckedVisit("4,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="4,11" <?php echo $this->getCheckedVisit("4,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="4,13"  <?php echo $this->getCheckedVisit("4,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="4,15" <?php echo $this->getCheckedVisit("4,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="4,17" <?php echo $this->getCheckedVisit("4,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="4,19" <?php echo $this->getCheckedVisit("4,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul id="d5"  >
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="5,9"   <?php echo $this->getCheckedVisit("5,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="5,11"   <?php echo $this->getCheckedVisit("5,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="5,13"   <?php echo $this->getCheckedVisit("5,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="5,15"   <?php echo $this->getCheckedVisit("5,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="5,17"   <?php echo $this->getCheckedVisit("5,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="5,19"   <?php echo $this->getCheckedVisit("5,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul id="d6"  >
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="6,9"   <?php echo $this->getCheckedVisit("6,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox"  name="visithours[]"  value="6,11"  <?php echo $this->getCheckedVisit("6,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox"  name="visithours[]"  value="6,13"  <?php echo $this->getCheckedVisit("6,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="6,15"   <?php echo $this->getCheckedVisit("6,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="6,17"   <?php echo $this->getCheckedVisit("6,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" name="visithours[]"  value="6,19"   <?php echo $this->getCheckedVisit("6,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul id="d7"  >
						<li><label class="checkbox"><input type="checkbox"  name="visithours[]"  value="7,9"  <?php echo $this->getCheckedVisit("7,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox"  name="visithours[]"  value="7,11"  <?php echo $this->getCheckedVisit("7,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox"  name="visithours[]"  value="7,13"  <?php echo $this->getCheckedVisit("7,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox"  name="visithours[]"  value="7,15"  <?php echo $this->getCheckedVisit("7,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox"  name="visithours[]"  value="7,17"  <?php echo $this->getCheckedVisit("7,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox"  name="visithours[]"  value="7,19"  <?php echo $this->getCheckedVisit("7,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   	</tr>
		   </table>
        </div>
        <div class="formelm" style="display:none" >
			<label><?php echo JText::_('COM_ELGERGON_DATE') ?></label>
            <div class="input-append date" id="stateDate"  data-date-format="dd/mm/yyyy  hh:ii">
                <input class="span2" size="16" type="text" name="stateDate" value="<?php echo date('d/m/Y H:i') ?>" readonly="readonly" >
                <span class="add-on"><i class="icon-calendar"></i></span>
            </div>
        </div>
        <div class="formelm c3">
           <?php echo $this->forms['projectstate']->getLabel('stateComments') . $this->forms['projectstate']->getInput('stateComments') ?>
        </div>
</fieldset>
<div class="clearfix">&nbsp;</div>
<script type="application/javascript" src="media/com_elgergon/node_modules/bootstrap-checkbox/dist/js/bootstrap-checkbox.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/projectfields.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/jquery.jec.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/dust-core-0.3.0.min.js" ></script>
<script src="media/com_elgergon/js/optionstemplate.js"></script>



<?php
    $htmlIndex = 0;
    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
?>

   <!-- div id="_modal" class="modal hide">
    <div class="modal-header">
        <h2><? php echo JText::_('COM_ELGERGON_SELECT_ENERGY_INSPECTOR') ?></h2>
    </div>
    <div class="modal-body">

    </div>
    <div class="modal-footer">
        
         <a href="#" class="btn btn-primary" id="addNewInspector">l</a>
         <a href="#" class="btn" id="closewin02">Cancel</a>
         <a href="#" class="btn btn-primary" id="okwin02">Save Changes</a>
    </div>
</div -->
<div id="ajax-modal" class="modal hide fade" tabindex="-1"></div>




