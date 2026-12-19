<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require_once JPATH_COMPONENT_SITE . '/libraries/joomla/notifications/notificatorimmediately.php';
 /**
  * Base class for immediately notification.
  * @package e-logism.libraries.joomla
  * @subpackage notifications
  * @author Christoforos J. Korifidis.
  * 
  */



class NotificatorImmediatelyImplementation extends NotificatorImmediately
{ 
    private $idPacket = null;
  
    function __construct($idProjectProjectState, $db = null, $mailer = null)
    {
        parent::__construct($idProjectProjectState, $db, $mailer);
        $this->tmplP = JPATH_COMPONENT_SITE . '/layouts/notificationmail_tmplimplementation.html';
        
        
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
        $data = array();
        $this->query->clear();
        $this->query->select('vechile, departure, im.comments, im.id, it.invoiceType, mt.movetype, imp.kefkod ')
                ->from('#__elg_ergon_projectstate_implementation_packet imp') 
                ->innerJoin('#__elg_ergon_projectstates_implementation im on imp.idImplementation = im.id and im.idProjectState = ' . $this->idProjectProjectState) 
                ->leftJoin('#__elg_ergon_movetype mt on imp.idMoveType = mt.id')
                ->leftJoin('#__elg_invoicetype it on imp.idInvoiceType = it.id');
        if($this->idPacket != null)
        {
            $this->query->where('imp.idPacket = ' . $this->idPacket);
        }
        $data['vechile'] = $this->db->loadAssoc();
        if(count($data['vechile']) == 0) return null;
        
        $this->query->clear();
        $this->query->select('p.id, pt.projectType, p.idCustomer,pst.stateComments')  
                    ->from('#__elg_ergon_projects p')   
                    ->innerJoin('#__elg_ergon_projecttypes pt on p.idProjectType = pt.id')
                    ->innerJoin('#__elg_ergon_projects_projectsstates pst on p.id = pst.idProject and pst.id = ' . $this->idProjectProjectState);
        $data['project'] = $this->db->loadAssoc();
        if(count($data['project']) == 0) return null;
        
        $this->query->clear();
        $this->query->select('surname, firstname, telephone, mobile, email')
                ->from('#__elg_ergon_customers where id = ' . $data['project']['idCustomer']);
        $data['customer'] = $this->db->loadAssoc();
        if(count($data['customer']) == 0) return null;
        
        
        $this->query->clear();
        $this->query->select('m.code, m.material, im.quantity, mu.materialunit')
            ->from('#__elg_ergon_projectstates_implementation_material im')
            ->innerJoin('#__elg_ergon_material m on im.idMaterial = m.id and im.idImplementation = ' . $data['vechile']['id'])
            ->innerJoin('#__elg_ergon_materialunit mu on m.idUnit = mu.id');
        
        if($this->idPacket != null)
        {
            $this->query->where('idPacket = ' . $this->idPacket);
        }
        $data['materials'] = $this->db->loadAssocList();
        //$dbg = $this->query->dump();
        return $data;          
    }
    
    
    
    public function sendMails($idNotificationType = null, $idPacket = null)
    {
        $this->idPacket = $idPacket;
        $data = $this->prepareDataForSend($idNotificationType);
        if($data === false) return;
        $mails = $data->mails;
        $notifications = $data->notifications;       
        require_once  $this->tbEngineP;
        $tbs = new clsTinyButStrong;
        $tbs->LoadTemplate($this->tmplP);
        $tbs->MergeField('f1', $data->tmplData['vechile']);
        $tbs->MergeField('f2', $data->tmplData['project']);
        $tbs->MergeField('f3', $data->tmplData['customer']);
        $tbs->MergeBlock('b', $data->tmplData['materials']);
        $mailer = $this->mailer;
        $mailer->isHTML(true);
        $source = $tbs->Source;
     
        
        foreach($notifications as $notification)
        {
            $dbData = $this->insNotification2DB($notification);
            foreach($mails as $mail)
            {
                $mailer->setSender(array(JText::_('COM_ELG_ERGON_NOTIFICATION_SENDER_EMAIL'), JText::_('COM_ELG_ERGON_NOTIFICATION_SENDER')));
                $mailer->setSubject(JText::_('COM_ELGERGON_SCHEDULED_VECHILE_DEPARTURE') . ' - ' . JText::_('COM_ELG_ERGON_NOTIFICATION_SUBJECT'));
                $messageBody = str_replace('[notificationType]', $notification->notificationType , str_replace('[name]', $mail->name, str_replace('[comments]', '', $source)));
                $dbData->idUser = $mail->idUser;
                $dbData->email = $mail->email;
                $dbData->messageBody = $messageBody; 
                
                $this->insMailsDeliverd2DB($dbData);
                $mailer->addRecipient($mail->email);
                $mailer->setBody($messageBody);
                $dbg = $messageBody;
                $mailer->Send();
                $mailer->ClearAllRecipients();
            }
            unset($mail);
        }
        unset($notification);        
    }   
}