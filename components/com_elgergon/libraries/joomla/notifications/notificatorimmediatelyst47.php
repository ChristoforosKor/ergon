<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require_once JPATH_SITE . '/components/com_elgergon/libraries/joomla/notifications/notificatorimmediately.php';
   
 /**
  * Base class for immediately notification.
  * @package e-logism.libraries.joomla
  * @subpackage notifications
  * @author Christoforos J. Korifidis.
  * 
  */



class NotificatorImmediatelySt47 extends NotificatorImmediately
{ 
       
  
    function __construct($idProjectProjectState, $db = null, $mailer = null)
    {
        parent::__construct($idProjectProjectState, $db, $mailer);
        $this->tmplP = JPATH_SITE . '/components/com_elgergon/layouts/notificationmail_tmpl47.html';
        
        
    }
   
    
    
    /**
     * Retus the data need by the message besed on ther corresping record of the idProjectProjectState.
     *  
     * @param INT $idNotificationType The notification type id, in the case the we have multiple notification type and we want to filter one.
     * 
     * @return array. An associative array of the 1st record found.
     * 
     */
    public function getTemplateData()
    {
        $this->query->clear();
        $this->query->select('ps.id, ps.idProject, p.idProjectType, pt.projectType, concat(c.firstname, \' \', c.surname) as customername, 
            c.telephone, c.mobile, ifNull(ps.stateComments, \'\') as comments, pst.projectStep, sst.stepState, idProjectStep, idNextStep, pnst.nextStep')
                ->from('#__elg_ergon_projects_projectsstates ps')
                ->innerJoin('#__elg_ergon_projects p on p.id = ps.idProject and ps.id = ' .$this->idProjectProjectState )
                ->innerJoin('#__elg_ergon_projecttypes pt on pt.id = p.idProjectType')
                ->innerJoin('#__elg_ergon_projectsteps pst on ps.idProjectStep = pst.id ')
                ->innerJoin('#__elg_ergon_projectnextsteps pnst on ps.idNextStep = pnst.id ')
                ->innerJoin('#__elg_ergon_stepstates sst on ps.idProjectStepState = sst.id ')
                ->innerJoin('#__elg_ergon_customers c on c.id = p.idCustomer');
        $stateData =  $this->db->loadAssoc();
        if($stateData == null) return $stateData;
        $dataTable = '';
         switch($stateData['idProjectType']) {
                case 1: $dataTable = '#__elg_ergon_projectstates_data_thermaldoma';
                    break;
                case 2: $dataTable = '#__elg_ergon_projectstates_data_thermalfaces';
                    break;
                case 4: $dataTable = '#__elg_ergon_projectstates_data_drybasement';
                    break;
                case 5: $dataTable = '#__elg_ergon_projectstates_data_gutters';
                    break;
                case 6: $dataTable = '#__elg_ergon_projectstates_data_dryasphaltic';
                    break;
                case 7: $dataTable = '#__elg_ergon_projectstates_data_floorelevation';
                    break;
                case 8: $dataTable = '#__elg_ergon_projectstates_data_stampedfloors';
                    break;
                case 15: $dataTable = '#__elg_ergon_projectstates_data_vatodoma';
                    break;
            }
            if($dataTable == '') return $stateData;
            $this->query->clear();
            $this->query->select('at.appointmentType, d.appointmentDate, ps.stateComments')
                    ->from('#__elg_ergon_appointment_types at')
                    ->innerJoin($dataTable . ' d on d.idAppointmentType = at.id ') 
                    ->innerJoin('#__elg_ergon_projects_projectsstates ps on d.idProjectState  =  ps.id and ps.idProject = ' . $stateData['idProject' ] );
                        
            $dbg= $this->query->dump();
            $extraData = $this->db->loadObject();
            if($extraData == null) return $stateData;
            
            $stateData['comments'] = $extraData->stateComments;
            $stateData['lblapptype'] =  JText::_('COM_ELGERGON_APPOINTMENT_TYPE') ;
            $stateData['apptype'] = $extraData->appointmentType ;
            $stateData['lblappdate'] =  JText::_('COM_ELGERGON_DATE_PROGRAMMED_APPOINTMENT') ;
            $stateData['appdate'] = JHTML::_('date', $extraData->appointmentDate, JText::_('DATE_FORMAT_LC2')) ;
            
            return $stateData;
            
           
    }
    
    
    
    public function sendMails($idNotificationType = null)
    {
        
        $data = $this->prepareDataForSend($idNotificationType);
        if($data === false) return;
        $mails = $data->mails;
        $notifications = $data->notifications;       
        require_once  $this->tbEngineP;
        $tbs = new clsTinyButStrong;
        $tbs->LoadTemplate($this->tmplP);
        $tbs->MergeField('b', $data->tmplData);
        if(file_exists(JPATH_COMPONENT_SITE . '/layouts/notificationmail_tmpl' . $data->tmplData['idProjectStep'] . '.html'))
        {
            $this->tmplP = JPATH_COMPONENT_SITE . '/layouts/notificationmail_tmpl' . $data->tmplData['idProjectStep'] . '.html';
        }
        $mailer = $this->mailer;
        $mailer->isHTML(true);
        $source = $tbs->Source;
     
        
        foreach($notifications as $notification)
        {
            $dbData = $this->insNotification2DB($notification);
            foreach($mails as $mail)
            {
                $mailer->setSender(array(JText::_('COM_ELG_ERGON_NOTIFICATION_SENDER_EMAIL'), JText::_('COM_ELG_ERGON_NOTIFICATION_SENDER')));
                $mailer->setSubject($notification->notificationType  . ' - ' . JText::_('COM_ELG_ERGON_NOTIFICATION_SUBJECT'));
                $messageBody = str_replace('[notificationType]', $notification->notificationType , str_replace('[name]', $mail->name, str_replace('[comments]', '', $source)));
                $dbData->idUser = $mail->idUser;
                $dbData->email = $mail->email;
                $dbData->messageBody = $messageBody; 
                $this->insMailsDeliverd2DB($dbData);
                $mailer->addRecipient($mail->email);
                if($data->tmplData['idNextStep']!=3) {
                    $messageBody = str_replace('#####', '',$messageBody);
                    $messageBody = str_replace('####', ' style="display:none" ',$messageBody);
                }
                else {
                    $messageBody = str_replace('#####', ' style="display:none" ',$messageBody);
                    $messageBody = str_replace('####', '',$messageBody);
                }
                $mailer->setBody($messageBody);
                $mailer->Send();
                $mailer->ClearAllRecipients();
            }
            unset($mail);
        }
        unset($notification);
     
    }   
   
    


}
?>