<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
// require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
    
 require JPATH_COMPONENT_SITE . '/models/modelsavestep2.php';

 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/notifications/notificatorimmediatelyfactory.php';
 /**
  * Job deal save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelImplementationEditSave extends ModelSaveStep2 //ModelSave
 { 
    function setState(JRegistry $state) {
       parent::setState($state);      
        $dt = DateTime::createFromFormat('d/m/Y', $this->tables['implementation']->implementationDate);
        $this->tables['implementation']->id = ($this->data->implementationpacket->idImplementation > 0 ? $this->data->implementationpacket->idImplementation : null);
        $this->tables['implementation']->implementationDate = $dt->format('Y-m-d');
        $this->tables['implementation']->idProject = $this->data->projects_projectsstates->idProject;
        $res = $this->tables['implementation']->store();       
        if(!$res) 
        {
            $state->set('errors', $this->tables['implementation']->getErrors());            
        }
        else 
        {
            $dt2 = DateTime::createFromFormat('d/m/Y H:i', $this->tables['implementationpacket']->departure);
            $this->tables['implementationpacket']->idImplementation = $this->tables['implementation']->id;
            $this->tables['implementationpacket']->departure = $dt2->format('Y-m-d H:i');
            $res2 = $this->tables['implementationpacket']->store();           
            if(!$res2 )
            {
                $state->set('errors', $this->tables['implementationpacket']->getErrors());
            }
            else 
            {            
                $params = new stdClass();
                $params->materials = $this->data->implementationmaterial->idMaterial;
                $params->quantities = $this->data->implementationmaterial->quantity;
                $params->ids = $this->data->implementationmaterial->idImplementationMaterial;
                $params->idPacket = array();
                foreach($params->materials as $item)
                {
                    $params->idPacket[] =  $this->tables['implementationpacket']->idPacket;
                }
                unset($item);
                DataUtils::storeImplementationMaterials($this->tables['implementationmaterial'], $this->getDb(), $params, $this->tables['implementation']->id, true);
                $oldPrst = JTable::getInstance('projects_projectsstates');
                $oldPrst->load(array('id'=>$this->tables['implementation']->idProjectState));
                $oldPrst->stateDate = $dt->format('Y-m-d');
                $oldPrst->stateComments =  $this->tables['projects_projectsstates']->stateComments;
                if($oldPrst->idProjectStepState == 1)
                {
                    $oldPrst->idProjectStepState = 2;
                }
                $oldPrst->idProjectState = 12;
                $oldPrst->store();
                $prt = JTable::getInstance('Projects','Table');
                $prt->load($this->data->projects_projectsstates->idProject);
                $notifier =  NotificatorImmediatelyFactory::getNotificator($oldPrst->id);
                if($notifier != null) {
                    $notifier->sendMails(null, $this->tables['implementationpacket']->idPacket);
                }
            }
        }
        parent::setState($state);
    }
}