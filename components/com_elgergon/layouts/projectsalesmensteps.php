<?php
/*------------------------------------------------------------------------
# com_elgergon: e-logism's salesmensteps.
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
defined('_JEXEC') or die('Restricted access');
?>
<a name="projectSteps"></a>              
<h3><?php echo JText::_('COM_ELGERGON_NEXT_PROGRESS') . ' ' .  $this->dataProjectHead->id . ' (' . $this->dataProjectHead->projectType . ') '?> </h3>
<span style="font-size:larger;font-weight:bold;"><?php echo JText::_('COM_ELGERGON_KEFALAIO_KODIKOS'), ': ', str_replace(',', ' - ', $this->kefkod);?></span>
<br /><br />
<a class="btn" href="index.php?option=com_elgergon&view=projectgallery&Itemid=113&id=<?php echo $this->dataProjectHead->id; ?>" ><?php echo JText::_('COM_ELGERGON_PHOTOGALLERY'); ?></a>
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
                        /**?>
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
                
                           <?php **/ elseif($appointment->idProjectStepState == 6): ?>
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
                    <?php echo $appointment->projectStep; ?>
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
                    <?php 
                        if ( !($appointment->idProjectStep == 47 && $appointment->idProjectStepState == 1) && !($appointment->idProjectStep == 7 && $appointment->idProjectStepState == 1) ):
                            echo $this->getAction($appointment->idProjectStep, $appointment->id, $appointment->idProjectStepState, $appointment); 
                        endif;
                    ?>                           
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
   