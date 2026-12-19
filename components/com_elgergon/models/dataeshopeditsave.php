<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 use Joomla\CMS\Factory;
 //require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
 //require 'datautils.php';
 require_once JPATH_SITE . '/components/com_elgergon/models/modelsavestep.php';
 require JPATH_COMPONENT_SITE . '/models/notifier.php';
 /**
  * Project save model.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataEshopEditSave extends ModelSaveStep //ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);   
        DataUtils::setDataFooter($this->tables['dataeshop'], $this->data->datafooter);
       $res = $this->tables['dataeshop']->store();
       if(!$res) 
       {
           $state->set('errors', $this->tables['dataeshop']->getErrors(), $state);
       }
       else
       {
           $idProjectState = $this->tables['dataeshop']->idProjectState;
           $this->tables['projectsstates']->id = $idProjectState;
           $this->saveStep(2, $this->tables['projectsstates'], $state, NULL);
           $db = Factory ::getDbo();           
           $notifyData = new stdClass();
           $notifyData->idType = 10;
           $notifyData->db = $db;
           $notifyData->idProject = $this->tables['projectsstates'] -> idProject;
           $notifyData->idStep = 103;
           $notifyData -> idProjectStepState = $this->tables['projectsstates'] -> idProjectStepState;
           $eshopUser = Factory::getUser(258);
//           $eshopUsers = DataUtils::getEshopUsers($db);
//           forEach ( $eshopUsers as $eshopUser)
//           {
               $notifyData -> name = $eshopUser -> name;
               $notifyData -> email =  'tsoler@infocall.gr'; // [$eshopUser -> email];
               $notifier = new ElgNotifier($notifyData);
               $notifier -> notify();
//           }
//           unset ( $eshopUser );    
       }
       
    }
}