<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Notiifcations base class.
  * @package e-logism.libraries.joomla
  * @subpackage notifications
  * @author Christoforos J. Korifidis.
  * 
  */



class Notificator
{ 
    protected $db = null;
    protected $query = null;
    protected $tmplP;
    protected $tbEngineP;
    protected $mailer;
  
    protected $notificationDb;
    protected $deliveryDB;
    protected $deliveryMailDB;
    protected $linkPrefix = 'http://ergon.krimatoglou.e-logism.gr/index.php?option=com_elg_ergon&view=project';
    /**
     * Construcor of the class.
     * @param Object $db The database object to use. If null the Joomla factory object will be used.  
     * @param Object $mailer The mailer object to use. If null the Joomla factory object will be used. 
     * 
     */
    function __construct($db = null, $mailer = null)
    {
        if($mailer == null)
        {
            $this->mailer = JFactory::getMailer();
        }
        else {
            $this->mailer = $mailer;
        }
        if($db == null) $db = JFactory::getDbo();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $this->db = $db;
        $this->query = $query;
        $libP = dirname(dirname(__DIR__));
        $this->tmplP = dirname($libP) . '/layouts/notificationmail_tmpl.html';
        $this->tbEngineP =   $libP . '/tbs/tbs_class.php'; 
        
        
    }
    
    /**
     * insert the data to the Notification and delivery tables. It returns the 2 new ids in an object.
     * @param Object $data The data to insert in the 2 tables 
     * @return Object stdClass An object that contains the  new inserted ids. The object properties are idNotification, idDelivery.
     */
    
    protected function insNotification2DB($data)
    {
        $notificationDO = $this->getNotificationDO();
        $nowDay = new DateTime();
        $endDate = $nowDay->add(new DateInterval('PT' . $data->endInterval . 'M'));
        $notificationDO->idProjectProjectState = $data->idProjectProjectState;
        $notificationDO->notificationLink = $this->linkPrefix . '&id=' . $data->idProject . '#projectSteps';
        $notificationDO->idNotificationType = $data->idNotificationType;
        $notificationDO->isComplete = 0;
        $notificationDO->startDate = $nowDay->format('Y-m-d');
        $notificationDO->endDate = $endDate->format('Y-m-d');
        $notificationDO->lastSend = $nowDay->format('Y-m-d');
        $notificationDO->notificationSubject = JText::_('COM_ELG_ERGON_NOTIFICATION_SUBJECT_FOR') . ' ' .$data->notificationType;
        $this->db->insertObject('#__elg_ergon_notification', $notificationDO);
        $idNotification = $this->db->insertid();
        $deliveryDO = $this->getDeliveryDO();
        $deliveryDO->sendDate = $nowDay->format('Y-m-d');
        $deliveryDO->idDeliveryType = 2;
        $this->db->insertObject('#__elg_ergon_notification_delivery', $deliveryDO);
        $idDelivery =  $this->db->insertid();
        $ret = new stdClass();
        $ret->idNotification = $idNotification;
        $ret->idDelivery = $idDelivery;
        return $ret;
    }
    
    
    protected function insMailsDeliverd2DB($data)
    {
        $this->db->insertObject('#__elg_ergon_notification_delivery_mail', $data);
        
    }
    /**
     * Returns the entity object for the notification db table with it's properties initialized to null.
     * @return type Object Then entity object
     */
    protected function getNotificationDO() {
        if($this->notificationDb == null)
        {
            $this->notificationDb = new stdClass();
        }
        $ob = $this->notificationDb;
        $ob->id=null;
        $ob->idNotificationType = null;
        $ob->isComlete = null;
        $ob->startDate = null;
        $ob->endDate = null;
        $ob->lastSend = null;
        $ob->idProjectProjectState = null;
        $ob->idUserCompleted = null;
        $ob->notificationSubject = null;
        $ob->notificationLink = null;
        
        return $ob;
    }
    
    /**
     * Returns the entity object for the notification delivery db table with it's properties initialized to null.
     * @return type Object Then entity object
     */
    protected function getDeliveryDO() {
        if($this->deliveryDB == null)
        {
            $this->deliveryDB = new stdClass();
        }
        $ob = $this->deliveryDB;
        $ob->id=null;
        $ob->sendDate = null;
        $ob->idDeliveryType = null;
               
        return $ob;
    }
    
    /**
     * Returns the entity object for the notification delivery email db table with it's properties initialized to null.
     * @return type Object Then entity object
     */
    protected function getDeliveryMailDO() {
        if($this->deliveryMailDB == null)
        {
            $this->deliveryMailDB = new stdClass();
        }
        $ob = $this->deliveryMailDB;
        $ob->id=null;
        $ob->idDelivery = null;
        $ob->idUser = null;
        $ob->email = null;
        $ob->idNotification = null;
        $ob->messageBody = null;
               
        return $ob;
    }
    
    
    
}
?>