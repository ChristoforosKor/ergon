<?php
/*------------------------------------------------------------------------
# com_elgergon: e-logism's project managment.
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/


defined('_JEXEC') or die('Restricted access');
use Joomla\CMS\Factory; 

require_once JPATH_COMPONENT . '/models/datautils.php';

$dataUtils = new DataUtils();
$form = JForm::getInstance('pmmessage', JPATH_ADMINISTRATOR . '/components/com_elgergon/models/forms/pmmessage.xml');
$user = Factory::getUser();

?>
<style>
    #body{width: 50rem}
    .project-message .loader {
        background-image: url(../../media/com_elgergon/images/loader_128_128.gif);
	display: none;
	background-position: center center;
	background-repeat: no-repeat;
	width: 100%;
	height: 128px;
    }
</style>
<div class="elg">
    <script type="text/javascript">
        function showProjectMessageControls() {
            
        }
    </script>
   <?php
        require 'partprojecthead.php';
        echo '<span style="font-size:larger;font-weight:bold" >', JText::_('COM_ELGERGON_KEFALAIO_KODIKOS'), ': ', str_replace(',', ' - ', $this->kefkod) . '</span>
<br /><br />
<a class="btn" href="index.php?option=com_elgergon&Itemid=113&view=projectgallery&id=', $this->dataProjectHead->id, '" >', JText::_('COM_ELGERGON_PHOTOGALLERY'), '</a>';
 if ( !$dataUtils -> isEshopUser( $user ) ):       
    echo '<a class="btn" href="index.php?option=com_elgergon&view=pmconversationlistproject&controller=pmconversationlistproject&layout=pmconversationlistproject&project_id=' , $this->dataProjectHead->id, '" >
', JText::_('COM_ELGERGO_PROJECT_MESSAGES') , '
</a> <button class="btn btn-primary" onclick="elgpmProject.newMessage()" >Νέο Μήνυμα</button>' ;
endif; ?>
    <div class="project-message" style="display:none">
        <div class="controls">
             <div>

                <?php echo $form -> getInput('connection_id'); ?>
                 <div>
                    <?php echo $form -> getLabel('user_id') . $form -> getInput('user_id'); ?>

                </div>
                <div>
                    <?php echo $form -> getLabel('subject') ?>
                      <select name="subject" id="subject">
                                    <option value=""></option>
                                    <option value="Επικοινωνία Άμεσα">Επικοινωνία Άμεσα</option>
                                    <option value="Επικοινωνία με Διοίκηση">Επικοινωνία με Διοίκηση</option>
                                    <option value="Πρόβλημα Έργου">Πρόβλημα Έργου</option>
                                    <option value="Διαδικασία Επίλυσης">Διαδικασία Επίλυσης</option>
                                    <option value="Επιλύθηκε">Επιλύθηκε</option>
                                </select>
                </div>
                <div>
                    <?php

                        echo $form -> getLabel('body') . $form -> getInput('body'); ?>
                </div>
                <p class="pm-message-buttons">
                    <button class="btn btn-primary" onclick="elgpmProject.elgSendMessage()">Αποστολή</button>
                </p>
            </div>
        </div>
        <div class="loader"></div>
    </div>
    <script type="text/javascript" src="media/com_elgergon/js/select2.min.js" ></script>
    <script type="application/javascript" src="media/com_elgergon/js/elgpmproject.js"></script>
<?php 
        echo '<div class="clearfix">&nbsp;</div>';
        
        require 'projectcustomer.php'; 
    ?>
    <h3><?php echo JText::_('COM_ELGERGON_PROJECT_DATA');?> </h3>
    <table  class="table"  >
        <?php 
            $htmlIndex = 0;
           if( !$dataUtils -> isEshopUser( $user ) ) :
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
                   endif;
        ?>     
        <tbody class="no-zebra" >
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROJECT_TYPE') ?></p>
                    <p><?php echo $this->dataProject->projectType ?></p>
                </td>
                
                    
                
                 <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROJECT_STATE') ?></p>
                    <p><?php echo $this->dataProjectState->projectState ?></p>
                </td>             
                <td>
                    <?php //if( $this -> dataProject -> idProjectType == 16 || $this -> dataProject -> idProjectType == 17 ): ?>
                    <p class="elg-label" ><?php echo JText::_('COM_ELG_ERGON_USER_RESPONSIBLE') ?></p>
                    <p><?php echo $this -> dataProject -> name ?></p>
                    <?php //endif; ?>
                </td>           
            </tr>
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CUSTOMERINTEREST') ?></p>
                    <p><?php echo $this->dataProject->customerInterest ?></p>
                </td>
                 <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROJECTMECHANIC') ?></p>
                    <p><?php echo $this->dataProject->projectMechanic ?></p>
                </td>
                  <td>
                    <?php if ($this->dataProject->idFinancialProgram > 0): ?>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_ENERGYINSPECTOR') ?></p>
                    <p  class="text-info"  ><?php echo $this->dataProject->inspectorName ?></p>
                    <?php endif; ?>
                </td>
                 
             </tr>
             <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_FINANCIAL_PROGRAM') ?></p>
                    <p  class="text-info"  ><?php echo $this->dataProject->financialProgram ?></p>
                </td>
                <td colspan="2" >
                    <p class="elg-label"  >Στοιχεία Χρηματοδοτικού Προγράμματος</p>
                    <p  class="text-info"  ><?php 
                    
                        if( isset ( $this -> data ->  financialProgramData14 ) ) : 
                            $financialProgramData14 = $this -> data ->  financialProgramData14;
                        else:
                            $financialProgramData14 = '';
                        endif;
                            echo array_reduce($this -> data -> financialProgramData,
                            
                            function($carry, $item) use( $financialProgramData14) {
                                if ( in_array( $item['financial_id'], [2, 10,  13] ) ):
                                    return $carry . $item['financial_detail'] . ': <strong class="text-success" >' . $item['financial_detail_property'] . ' ' . $item['financial_property_extra_value'] .  '</strong><br />';
                                elseif( $item['financial_id'] === '14'  && count( $financialProgramData14 ) > 0 ):
                                    return $carry . $item['financial_detail'] . ': <br /><strong class="text-success" >' . implode( ',', $financialProgramData14 )  .  '</strong><br />';
                                elseif( $item['financial_id'] === '11' ):
                                    return $carry . $item['financial_detail'] . ': <strong class="text-success" >' . ( new DateTime( $item['financial_property_extra_value'], new DateTimeZone('Europe/Athens') ) ) -> format('d/m/Y') .  '</strong><br />';
                                else:
                                    return $carry . $item['financial_detail'] .  ': <strong class="text-success" >' . JText::_('JYes') . '</strong><br />';
                                endif;
                            }, '') ?></p>
                </td>
                
             </tr>
             
             <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_COUNTY') ?></p>
                    <p><?php echo $this->dataProject->county ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROJECT_BUILDER') ?></p>
                    <p><?php echo $this->dataProject->projectBuilder ?></p>
                </td>
                 <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_ASSOCIATED_PROJECT') ?></p>
                    <p>
                            <?php echo ( isset ( $this->dataProject->idProjectAssociation ) ?  $this->dataProject->idProjectAssociation : '' )?>
                    </p>
                </td>
               
                         
            </tr>
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CITY') ?></p>
                    <p><?php echo $this->dataProject->municipality ?></p>
                </td>
               <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROJECT_TILE_ROOF_MAN') ?></p>
                    <p><?php echo $this->dataProject->projectTileRoofMan ?></p>
                </td>
                <td>
                    <?php if ($this->dataProject->idFinancialProgram > 0): ?>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_BANK') ?></p>
                    <p  class="text-info" ><?php echo $this->dataProject->bank ?></p>
                    <?php endif; ?>
                </td> 
                
            </tr>
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_ADDRESS') ?></p>
                    <p><?php echo $this->dataProject->projectAddress ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROJECT_PLATEMAN') ?></p>
                    <p><?php echo $this->dataProject->projectPlateMan ?></p>
                </td>
                 <td>
                    <?php if ($this->dataProject->idFinancialProgram > 0): ?>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_BANK_CONTACT') ?></p>
                    <p class="text-info" ><?php echo $this->dataProject->bankContact ?></p>
                    <?php endif; ?>
                </td>
                
            </tr>
            <tr>
                <td colspan="3">
                     <div style="font-weight:bold; text-decoration: underline"><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS'); ?></div>
                    <?php echo nl2br($this->dataAppointments[count($this->dataAppointments)-1]->stateComments); ?> 
                </td>
            </tr>
            <tr>
                <td colspan="3">
                         <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CUSTOMER_USER_APPLY') ?></p>
                        <p class="text-info" ><?php echo $this->dataProject->userCreated ?></p>
                   
                </td>
            </tr>
        </tbody>
    </table>
    
   <label><?php  echo JText::_('COM_ELGERGON_VISIT_HOURS') ?></label>
     <table class="table table-bordered table-condensed">
			<tr>
				<th>Δευτέρα</th>
				<th>Τρίτη</th>
				<th>Τετάρτη</th>
				<th>Πέμπτη</th>
				<th>Παρασκευή</th>
				<th>Σάββατο</th>
				<th>Κυριακή</th>
			</tr>
		   	<tr>
		   		<td class="multiple-check">
                                    <ul>
                                        <li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("1,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
                                        <li><label class="checkbox"><input type="checkbox"  disabled="disabled" <?php echo $this->getCheckedVisit("1,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
                                        <li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("1,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
                                        <li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("1,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
                                        <li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("1,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
                                        <li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("1,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
                                    </ul>
				</td>
		   		<td class="multiple-check">
					<ul>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("2,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("2,11", $this->visithours) ?>> 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("2,12", $this->visithours) ?>> 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("2,15", $this->visithours) ?>> 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("2,17", $this->visithours) ?>> 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("2,19", $this->visithours) ?>> 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("3,9", $this->visithours) ?>> 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("3,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("3,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("3,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("3,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("3,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("4,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("4,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox"  disabled="disabled" <?php echo $this->getCheckedVisit("4,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("4,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("4,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("4,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("5,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("5,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("5,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("5,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("5,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("5,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("6,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("6,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("6,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("6,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("6,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("6,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   		<td class="multiple-check">
					<ul>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("7,9", $this->visithours) ?> > 09:00 - 11:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("7,11", $this->visithours) ?> > 11:00 - 13:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("7,13", $this->visithours) ?> > 13:00 - 15:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("7,15", $this->visithours) ?> > 15:00 - 17:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("7,17", $this->visithours) ?> > 17:00 - 19:00</label></li>
						<li><label class="checkbox"><input type="checkbox" disabled="disabled" <?php echo $this->getCheckedVisit("7,19", $this->visithours) ?> > 19:00 - 21:00</label></li>
					</ul>
				</td>
		   	</tr>
		   </table>
   
   <?php 
   
   
   
   
   /**-----------------------supervisor only-----------------and eshop for eshop projects types**/ 
    
  // $groups = JFactory::getApplication()->getUserState("com_elgergon.user_groups");

   $groups = $user -> groups;
//   if ( in_array(12, $groups) || in_array(13, $groups) || in_array(14, $groups) || in_array(15, $groups)  || in_array(11, $groups)  ||  DataUtils::isEshopUser() || DataUtils::isSalesManSuperVisor() ): 
   if ( $dataUtils -> canMakePojectSteps($user, $this -> dataProject -> idProjectType )  ):  ?>
   <a name="projectSteps"></a>              
   <h3><?php echo JText::_('COM_ELGERGON_NEXT_PROGRESS') . ' ' .  $this->dataProjectHead->id . ' (' . $this->dataProjectHead->projectType . ') '?> </h3>
   
   <?php echo '<span style="font-size:larger;font-weight:bold;">', JText::_('COM_ELGERGON_KEFALAIO_KODIKOS'), ': ', str_replace(',', ' - ', $this->kefkod), '</span>'; ?>
<br /><br />
<a class="btn" href="index.php?option=com_elgergon&view=projectgallery&Itemid=113&id=<?php echo $this->dataProjectHead->id; ?>" ><?php echo JText::_('COM_ELGERGON_PHOTOGALLERY'); ?></a>
<?php if ( !$dataUtils -> isEshopUser( $user ) && !DataUtils::isSalesMan() ): ?>
<a class="btn" href="index.php?option=com_elgergon&view=pmconversationlistproject&controller=pmconversationlistproject&layout=pmconversationlistproject&project_id=<?php echo $this->dataProjectHead->id; ?>" >
<?php echo JText::_('COM_ELGERGO_PROJECT_MESSAGES'); ?>
</a>
<h4><?php echo JText::_('COM_ELGERGON_PHONE_CALLS'); ?> <button type="button" class="btn" id="toggle-calls" > + </button></h4>
<script type="text/javascript" async>
    document.getElementById('toggle-calls').addEventListener('click', toggleCalls);
    function toggleCalls(ev) {
        var cCont = document.getElementById('calls-list');
        if(cCont.style.display === 'none'){
            cCont.style.display = 'block';
            document.getElementById('toggle-calls').textContent = ' - ';
        }
        else {
            cCont.style.display = 'none';
            document.getElementById('toggle-calls').textContent = ' + ';
        }
    }
</script>        
<div id="calls-list" style="display:none">
    <?php
        $cnt = count($this->calls);
        if($cnt >0):
    ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?php echo JText::_('COM_ELGERGON_DATE'); ?></th>
                <th><?php echo JText::_('COM_ELG_ERGON_PROJECT_CALL_TYPE'); ?></th>
                <th><?php echo JText::_('COM_ELGERGON_CALL_NUMBER'); ?></th>
                <th><?php echo JText::_('COM_ELGERGON_DURATION'); ?></th>
                
            </tr>
        </thead>
            
        <tbody>
            <?php 
            
            foreach($this->calls as $item): ?>
            <tr>
                <td><?php echo CommonUtils::getDateFormated($item['callDate'], 'd/m/Y H:i'); ?></td>
                <td><?php echo CommonUtils::getCallType($item['callType']); ?></td>
                <td><?php echo $item['callNumber']; ?></td>
                <td style="text-align:right"><?php echo $item['callDuration']; ?></td>                
              
            </tr>
            <?php endforeach;  ?>
        </tbody>
    </table>   
    <?php else : ?>
    <p><?php echo JText::_('COM_ELG_NO_RECORDS'); ?></p>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="clearfix">&nbsp;</div>
   <table  class="table">
        <thead>
            <tr>
               
                 <td>
                    <?php echo JText::_('COM_ELGERGON_APPOINTMENT_DATE') ?>
                </td>
                <td>
                    <?php echo JText::_('COM_ELGERGON_STEP') ?>
                </td>
                
                <td>
                    <?php  echo JText::_('COM_ELGERGON_DATE_RECORDED') ?>
                </td>
                 <td>
                    <?php echo JText::_('COM_ELGERGON_STATE') ?>
                </td>
                <th style="width:200px;text-align:center">
                    <?php echo JText::_('COM_ELGERGON_NEXT_STEP') ?>
                </th>
            </tr>
            
        </thead>
        <tbody>
            <?php
            $cntApp = count($this->dataAppointments); 
            $delay = "";
            $cnt = 0;
            if($cntApp > 0) :
                $today = new DateTime();
                $today->setTime(0, 0,0);
                foreach($this->dataAppointments as $appointment): 
                    if($appointment->idProjectStepState == 51): 
                        ?>
                        <tr>
                           
                            <td>
                                <?php echo CommonUtils::getDateFormated($appointment->stateRecordedDate, 'd /m /Y H:i'); ?>
                            </td>
                            <td colspan="3" <?php echo  $this->getIndicatorClass($appointment) ?> >
                                <?php echo $this->getStopLabel($appointment); ?>
                            </td>
                            <td <?php echo  $this->getIndicatorClass($appointment) ?> >
                                <?php  echo $this->getAction($appointment->idProjectStep, $appointment->id, $appointment->idProjectStepState, $appointment) ; ?>
                            </td>
                       </tr>
                       <tr>
                           <td colspan="3">
                               <div style="font-weight:bold; text-decoration: underline"><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS'); ?></div>
                               <?php 
                               if($appointment->idProjectStep == 4 && count($this->data->extraTechData) > 0)
                                {
                                    foreach($this->data->extraTechData as $item)
                                    {
                                        if($item->idProjectState == $appointment->id) 
                                        {
                                            echo '<ul><li>', JText::_('COM_ELGERGON_PROGRAMED_APPOINTMENT_TYPE'), ': ', $item->appointmentType, '</li><li>', JText::_('COM_ELGERGON_DATE_PROGRAMMED_APPOINTMENT'), ' ', $item->appointmentDate, '</li>COM_ELGERGON_PROGRAMED_APPOINTMENT_TYPE</ul>';
                                        }
                                    }
                                    unset($item);
                                }
                               
                               echo nl2br($appointment->stateComments) ?>
                           </td>
                       </tr>
                
                           <?php elseif($appointment->idProjectStepState == 6): ?>
                        <tr>
                          
                             
                            <td>
                                <?php echo CommonUtils::getDateFormated($appointment->stateRecordedDate, 'd /m /Y H:i'); ?>
                            </td>
                            <td colspan="3" <?php echo  $this->getIndicatorClass($appointment) ?> >
                                <?php echo $this->getStopLabel($appointment); ?>
                            </td>
                            <td >
                                <?php echo $this->getAction($appointment->idProjectStep, $appointment->id, $appointment->idProjectStepState, $appointment) ; // $this->getStepStateLabel($appointment);  ?>
                            </td>
                       </tr>
                       <tr style="border-top:none">
                           <td colspan="3">
                               <div style="font-weight:bold; text-decoration: underline"><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS'); ?></div>
                               <?php
                                if($appointment->idProjectStep == 4 && count($this->data->extraTechData) > 0)
                                {
                                    foreach($this->data->extraTechData as $item)
                                    {
                                        if($item->idProjectState == $appointment->id) 
                                        {
                                            echo '<ul><li>', JText::_('COM_ELGERGON_PROGRAMED_APPOINTMENT_TYPE'), ': ', $item->appointmentType, '</li><li>', JText::_('COM_ELGERGON_DATE_PROGRAMMED_APPOINTMENT'), ' ', $item->appointmentDate, '</li>COM_ELGERGON_PROGRAMED_APPOINTMENT_TYPE</ul>';
                                        }
                                    }
                                    unset($item);
                                }
                                elseif($appointment->idProjectStep == 7 && count($this->data->proposals) > 0 )
                                {
                                   echo  DataUtils::getRankedProposalList($this->data->proposals), '<br />';
                                }
                                echo (trim($appointment->stateComments) != '' ? nl2br($appointment->stateComments) : ''); 
                                ?>
                           </td>
                       </tr>
                <?php else : 
                    ?>
            <tr>
                
                <td >
                   <?php 
                    
                        if($cnt == 0)
                        {
                            $date1 = new DateTime($appointment->stateDate);
                            $date1->setTime(0,0,0);
                            $interval = $date1->diff($today);
                            $delay =  $interval->days;
                            if($interval->invert == 1)
                            {
                                $delay =  $delay * -1 ;
                                $class = 'text-success';
                            }
                            elseif($delay > 2)
                            {
                                $class = 'text-error';
                            }
                            else
                            {
                                $class = 'text-notice';
                            }
                        }
                        else
                        {
                            $delay = "";
                        }
                        echo  CommonUtils::getDateFormated($appointment->stateDate, 'd /m /Y H:i'), ($cnt == 0 && $appointment->idProjectStep != 101 && !($appointment->idProjectStep == 100 && $appointment->idProjectStepState == 2) && $appointment->idProjectStepState != 5 ? '<em style="padding:1ex" class="' . $class . '" >(' . $delay . ')</em>' : '') ;  
                        $cnt ++;
                        ?>
                   
                </td>
                <td>
                    <?php 
                    if ( $this -> dataProject -> idProjectType == 10 && $appointment->idProjectStep == 2)
                    {
                        echo "Αναμονή Επικοινωνίας";
                    }
                    else
                    {
                        echo $appointment->projectStep; 
                    }
                        ?>
                </td>
                <td>
                    <?php echo CommonUtils::getDateFormated($appointment->stateRecordedDate, 'd /m /Y H:i:s') ; ?>
                </td>
                <td>
                    <?php 
                       
                        echo '<span ' . $this->getIndicatorClass($appointment) . ' >' . $this->getStepStateLabel($appointment) . '</span>'; 
                    ?>
                </td>
                <td>
                    <?php echo $this->getAction($appointment->idProjectStep, $appointment->id, $appointment->idProjectStepState, $appointment); ?>
                            
                </td>
                 </tr>
                <tr >
                    <td colspan="5" style="border-top: none;padding-top:0">
                         <div style="font-weight:bold; text-decoration: underline"><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS'); ?></div>
                         <?php 
                               if($appointment->idProjectStep == 4 && count($this->data->extraTechData) > 0)
                               {
                                    foreach($this->data->extraTechData as $item)
                                    {
                                        echo '<ul><li>', JText::_('COM_ELGERGON_PROGRAMED_APPOINTMENT_TYPE'), ': ', $item->appointmentType, '</li><li>', JText::_('COM_ELGERGON_DATE_PROGRAMMED_APPOINTMENT'), ' ', CommonUtils::getDateFormated($item->appointmentDate, 'd /m /Y H:i'), ($item->appointmentDateTo != null ? ' - ' . CommonUtils::getDateFormated($item->appointmentDateTo , 'd /m /Y H:i') : ''),  '</li></ul>';
                                    }
                                   unset($item);
                               }
                               elseif($appointment->idProjectStep == 7 && count($this->data->proposals) > 0 )
                               {
                                   echo  DataUtils::getRankedProposalList($this->data->proposals), '<br />';
                               }
                            echo (trim($appointment->stateComments) != '' ? nl2br($appointment->stateComments) : ''); ?>
                    </td>
                </tr>
           
            <?php
                    endif;
                endforeach;
             else:
                ?>
            <tr>
                <td colspan="3">
                    <?php echo JText::_('COM_ELGERGON_NO_RECORDS_FOUND_APPOINTMENTS') ?>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
   
   <?php
   elseif(in_array(17, $groups)):
       require JPATH_COMPONENT_SITE . '/layouts/projectsalesmensteps.php';
    endif; //supervisor section
    
     if( in_array(13, $groups) || in_array(12, $groups)): ?>
        <a href="index.php?option=com_elgergon&view=projectcost&Itemid=113&id=<?php echo $this->idProject ?>" class="btn"><?php echo JText::_('COM_ELGERGON_SHOW_DETAILED_COST'); ?></a>
    <?php endif; ?>
    <?php if(in_array(13,$groups) || (in_array(12, $groups) && $this -> dataProject -> idProjectType == 16 ) ): ?>
        <a href="index.php?option=com_elgergon&view=projectdelete&controller=controllerdelete&model=project&delPrev=projectdeleteitem&id=<?php echo $this->idProject ?>" class="btn btn-danger pull-right"><?php echo JText::_('COM_ELGERGON_DELETE_PROJECT'); ?></a>
    <?php endif; ?>
  
</div>

