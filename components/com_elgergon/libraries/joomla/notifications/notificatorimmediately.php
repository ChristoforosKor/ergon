<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require_once JPATH_SITE . '/components/com_elgergon/libraries/joomla/notifications/notificator.php';
 /**
  * Base class for immediately notification.
  * @package e-logism.libraries.joomla
  * @subpackage notifications
  * @author Christoforos J. Korifidis.
  * 
  */



class NotificatorImmediately extends Notificator
{ 
       
    protected $idPojectProjectsState;
    
    
    
    /**
     * Constructor of the Class.
     * @param INT $idProjectProjectState id of the projecst_projectsstates table 
     * @param Object $db The database object to use. If null the parent's object will be used.
     * @param Object $mailer The mailer object to use. If null the the parent's object will be used.
     * 
     */
    function __construct($idProjectProjectState, $db = null, $mailer = null)
    {
        parent::__construct($db, $mailer);
        $this->idProjectProjectState = $idProjectProjectState;
        $libP = dirname(dirname(__DIR__));
       
        
    }
    
    /**
     * return the mails and the users real names that are subscred to get the mail of the correspondinf idProjectProjectState step.
     * @param INT $idNotificationType The notification type id, in the case the we have multiple notification type and we want to filter one.
     * 
     * @return Array An array of entity objects.
     * 
     */
    public function getImmediatelyMails($idNotificationType=null)
    {
        $this->query->clear();
        $this->query->select('distinct u.name, u.email, u.id as idUser')
                ->from('#__elg_ergon_projects_projectsstates ps')
                  -> innerJoin('#__elg_ergon_projects p on p.id = ps.idProject')
                ->innerJoin('#__elg_ergon_notification_type nt on nt.idProjectStep = ps.idProjectStep and  ps.id = ' 
                        . $this->idProjectProjectState . ' and ( isImmediately = 1 or  ( p.idProjectType = 10 and ps.idProjectStep = 2) ) ' .
                    ($idNotificationType != null ? ' and id = ' . $idNotificationType  : ''))
                ->innerJoin('#__elg_ergon_notification_type_usergroup nu on nu.idNotificationType = nt.id')
                ->innerJoin('#__user_usergroup_map um on um.group_id = nu.idGroup')
                ->innerJoin('#__users u on um.user_id = u.id' );
        //$dbg = $this->query->dump();
        
       
        return $this->db->loadObjectList();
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
        $this->query->select('ps.idProject, pt.projectType, concat(c.firstname, \' \', c.surname) as customername, c.telephone
            , c.mobile, ifNull(ps.stateComments, \'\') as comments, pst.projectStep, sst.stepState, idProjectStep, p.idProjectType, ifNull(pns.nextStep, \'\') as nextStep, ps.stateDate')
                ->from('#__elg_ergon_projects_projectsstates ps')
                ->innerJoin('#__elg_ergon_projects p on p.id = ps.idProject and ps.id = ' . $this->idProjectProjectState )
                ->innerJoin('#__elg_ergon_projecttypes pt on pt.id = p.idProjectType')
                ->innerJoin('#__elg_ergon_projectsteps pst on ps.idProjectStep = pst.id ')
                ->innerJoin('#__elg_ergon_stepstates sst on ps.idProjectStepState = sst.id ')
                ->innerJoin('#__elg_ergon_customers c on c.id = p.idCustomer')
                ->leftJoin('#__elg_ergon_projectnextsteps pns on pns.id = ps.idNextStep');
         // $dbg = $this->query->dump();
        $res = $this->db->loadAssoc();
        $res['comments'] = dataUtils::getHistoryComments($this->db, $res['idProject']);
        return $res;
    }
    
    
    /**
     * Returns the notifications corresponding to the current idPojectProjectsState
     */
    public function getNotifications($idNotificationType = null)
    {
        $this->query->clear();
        $this->query->select('nt.id as idNotificationType, nt.notificationType,  nt.recurrence
            , endInterval, notificationType, isImmediately, isPeriodic, ps.id as idProjectProjectState, p.idProjectType')
                -> from('#__elg_ergon_projects_projectsstates ps')
                -> innerJoin('#__elg_ergon_projects p on p.id = ps.idProject')
                -> innerJoin('#__elg_ergon_notification_type nt on nt.idProjectStep = ps.idProjectStep and  ps.id = ' . $this->idProjectProjectState
                        . ' and (isImmediately = 1 or ( p.idProjectType = 10 and ps.idProjectStep = 2) )' . ($idNotificationType != null ? ' and id = ' .  $idNotificationType  : ''))
                ;
       // $dbg = $this->query->dump();
      
        return $this->db->loadObjectList();
    }
    
    /**
     * Check 's if the circumstances to send mails are fullfilled and prepares the corresponfing data.
     * In case the cirumstances are not fullfiled it returns false.
     * 
     * @return mixed false if the cirumstances to send mail are not fullfiled. Otherwise it returns the obeject that contains the data to send.
     * The Object is in form Object( notifications: array, mails: array, tmplData: object); 
     */
    protected function prepareDataForSend($idNotificationType = null)
    {        
        $notifications = $this->getNotifications($idNotificationType);
        if(count($notifications)== 0 ) return false;
        $ret = new stdClass();
        $ret->notifications = $notifications;
        $mails = $this->getImmediatelyMails($idNotificationType);
        if(count($mails) == 0) return false;        
        $ret->mails = $mails;
        $tmplData = $this->getTemplateData();
        if($tmplData == null) return ;
        $ret->tmplData = $tmplData;
        return $ret;
    }


    
    public function sendMails($idNotificationType = null)
    {
        
        $data = $this->prepareDataForSend($idNotificationType);
        if($data === false) return;
        $mails = $data->mails;
        $notifications = $data->notifications;       
        require_once  $this->tbEngineP;
        $tbs = new clsTinyButStrong;
       // $dbg = JPATH_COMPONENT_SITE . '/layouts/notificationmail_tmpl' . $data->tmpldata['idProjectStep'] . '.html';
//        if(file_exists(JPATH_COMPONENT_SITE . '/layouts/notificationmail_tmpl' . $data->tmplData['idProjectStep'] . '.html'))
//        {
//            $this->tmplP = JPATH_COMPONENT_SITE . '/layouts/notificationmail_tmpl' . $data->tmplData['idProjectStep'] . '.html';
//        }
        $this -> tmplP = $this -> getMailTemplate( $data );
        $tbs->LoadTemplate($this->tmplP);
        $tbs->MergeField('b', $data->tmplData);
        $tbs->MergeBlock('c', $data->tmplData['comments']);
        $mailer = $this->mailer;
        $mailer->isHTML(true);
        $source = $tbs->Source;
     
       
        foreach($notifications as $notification)
        {
            $dbData = $this->insNotification2DB($notification);
            foreach($mails as $mail)
            {
                $mailer->setSender(array(JText::_('COM_ELG_ERGON_NOTIFICATION_SENDER_EMAIL'), JText::_('COM_ELG_ERGON_NOTIFICATION_SENDER')));
                $mailer->setSubject($notification->notificationType . ' - ' . JText::_('COM_ELG_ERGON_NOTIFICATION_SUBJECT'));
                $messageBody = str_replace('[notificationType]', $notification->notificationType , str_replace('[name]', $mail->name, str_replace('[comments]', '', $source)));
                $dbData->idUser = $mail->idUser;
                $dbData->email = $mail->email;
                $dbData->messageBody = $messageBody; 
                $this->insMailsDeliverd2DB($dbData);
                $mailer->addRecipient($mail->email);
                $mailer->setBody($messageBody);
                $mailer->Send();
                $mailer->ClearAllRecipients();
            }
            unset($mail);
        }
        unset($notification);
    
    }  
    
    public function getMailTemplate( $data )
    {
        if ( $data -> tmplData['idProjectType'] == 10 && $data -> tmplData['idProjectStep'] == 2)
        {
            $tmplType = '';
        }
        else
        {
            $tmplType = $data-> tmplData['idProjectStep'];
        }
        
        if(file_exists(JPATH_COMPONENT_SITE . '/layouts/notificationmail_tmpl' . $tmplType . '.html'))
        {
            return JPATH_COMPONENT_SITE . '/layouts/notificationmail_tmpl' . $tmplType . '.html';
        }
        return '';
    }
}
