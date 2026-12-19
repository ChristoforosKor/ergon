<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
   // require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
     require JPATH_COMPONENT_SITE . '/models/modelsavestep.php';
     require JPATH_COMPONENT_SITE . '/models/transformer.php';
      include_once JPATH_COMPONENT_SITE . '/models/notifier.php';
 /**
  * Appointment save model.
  * @package e-logism.ergon.site.
  * @subpackage models.
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelProjectStateEditSave extends ModelSaveStep
 { 
    function setState(JRegistry $state) 
    {
        parent::setState($state);  
        $input = JFactory::getApplication()->input;
        $toDo = $input -> getInt('reset',0);
        $idOldSalesMan = $this ->getDb() -> setQuery('select idSalesMan from #__elg_ergon_projects where id = ' . $this -> tables['projectsstates'] -> idProject ) -> loadResult();
        if($toDo == 0):
            $toDo =  $input -> getInt('isNotReallyInterest',0);
            if($toDo == 1) 
                $toDo = 'cancel';
            elseif($toDo == 2)
                $toDo = 'suspend';
            else
                $toDo = '';
        else:
            $toDo = 'reset';
        endif;
        if(in_array(13, JFactory::getUser()->groups) ||  in_array(15, JFactory::getUser()->groups) ):            
            $this->tables['projectsstates']->stateComments = DataUtils::setManagerComments($this->tables['projectsstates']->stateComments);
        endif;
        $tres = Transformer::transform($this->tables['projectsstates'], $toDo);
        if($tres) return;
        if(file_exists(JPATH_COMPONENT_SITE . '/models/savestepstate' . $this->tables['projectsstates']->idProjectStep . '.php')):
            if( $state->get('edit',0) == 0):
                $this->saveStep($this->tables['projectsstates']->idProjectStep, $this->tables['projectsstates'], $state, null);
                return;
            endif;
        endif;
        $this->tables['projectsstates']->stateDate = CommonUtils::reformDateString($this->tables['projectsstates']->stateDate, 'd/m/Y H:i', 'Y-m-d H:i');
        $this->tables['projectsstates']->store();  
        $idProjectType = DataUtils::getProjectType($this ->getDb(), $this -> tables['projectsstates'] -> idProject ); 
        if ( ( $idProjectType == 16 || $idProjectType == 17 ) && $idOldSalesMan != $this -> tables['projects'] -> idSalesMan ):
            $this -> tables ['projects'] -> id = $this -> tables['projectsstates'] -> idProject;
            $this -> tables ['projects'] -> store();
            $this -> notifySalesMan($this ->getDb(), $this -> tables['projects']);
        elseif ( $idProjectType == 10):
            
            $notifyData = new stdClass();
            $notifyData->idType = 10;
            $notifyData->db = $this -> getDb();
            $notifyData->idProject = $this->tables['projectsstates'] -> idProject;
            $notifyData->idStep = $this->tables['projectsstates']-> idProjectStep;
            $eshopUsers = DataUtils::getEshopUsers( $this -> getDb() ); 
            forEach ( $eshopUsers as $eshopUser)
            {
               $notifyData -> name = [$eshopUser -> name];
               $notifyData -> email =  $eshopUser -> email;
               $notifier = new ElgNotifier($notifyData);
               $notifier -> notify();
             }
             unset ( $eshopUser );    
           
        endif;
    }
    
     private function notifySalesMan($db, $tbProject, $idStep =null)
    {
     
        $notifyData = new stdClass();
        $notifyData -> idType = $tbProject -> idProjectType;
        $notifyData -> db = $db;
        $notifyData -> idUser = $tbProject -> idSalesMan;
        $notifyData -> idProject = $tbProject -> id;
        $notifyData -> idStep = $idStep;
        $notifier = new ElgNotifier( $notifyData );
        $notifier -> notify();
    }
}   
