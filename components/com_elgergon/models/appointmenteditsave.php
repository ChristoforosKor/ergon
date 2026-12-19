<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
    require JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Appointment save model.
  * @package e-logism.ergon.site.
  * @subpackage models.
  * @author Christoforos J. Korifidis.
  * 
  */
  
 class ElgergonModelAppointmentEditSave extends ModelSave
 { 
    function setState(JRegistry $state) 
    {
        parent::setState($state);
        $db = $this -> getDb();
        $idStep = 0;
        $idStepState = 0;
        $id = $state->get('idProjectProjectState');
        $edit = $state -> get('edit',0);
        $this -> tables['projectsstates'] -> idUser = JFactory::getUser() -> id;
        if(in_array(13, JFactory::getUser() -> groups) || in_array(15,  JFactory::getUser() -> groups)):
            $this -> tables['projectsstates'] -> stateComments = DataUtils::setManagerComments($this -> tables['projectsstates'] -> stateComments);
        endif;
        
        if ($edit == 0):
            $this -> tables['projectsstates'] -> load($state->get($id));
            $idStep = $this -> tables['projectsstates'] -> idProjectStep;
            $idStepState = $this -> tables['projectsstates'] -> idProjectStepState;
            if ($this -> tables['projectsstates'] -> stateRecordedDate == ''):
               $this -> tables['projectsstates'] -> stateRecordedDate = date('Y-m-d H:i:s');
            endif;
            
            if($this -> data -> projectsstates -> isReallyInterest == 1):
                $this -> tables['projectsstates'] -> idProjectState = 3;
                $this -> tables['projectsstates'] -> idProjectStepState = 1;
            elseif ($this -> data -> projectsstates -> isReallyInterest == 2):
                $this -> tables['projectsstates'] -> idProjectState = 3;
                $this -> tables['projectsstates'] -> idProjectStepState = 4;
                $tmpComments = $this -> tables['projectsstates'] -> stateComments;              
                $this -> tables['projectsstates'] -> stateComments = null;
            else:
                $this -> tables['projectsstates'] -> idProjectState = 2;
                $this -> tables['projectsstates'] -> idProjectStepState = 5;
            endif;
            
            
            if ($this -> tables['projectsstates'] -> idProjectStep == 2):
                $this -> tables['projectsstates'] -> id = $state->get('id');
            else:
                $this -> tables['projectsstates'] -> idProjectStep = 2;
            endif;
            $dt = DateTime::createFromFormat('d/m/Y H:i', $this -> tables['projectsstates'] -> stateDate);
            if($this -> tables['projectsstates'] -> idProjectStepState == 4):
                $tmpDate = $dt -> format('Y-m-d H:i:s');
                $this -> tables['projectsstates'] -> stateDate = null;
            else:
                $this -> tables['projectsstates'] -> stateDate = $dt->format('Y-m-d H:i:s');
            endif;
            $res = $this -> tables['projectsstates'] -> store();

            if(!$res):
                $state -> set('errors', $this -> tables['projectsstates'] -> getErrors());
            else: 
                if($id === null):
                    $id = $this -> tables['projectsstates'] -> id;
                endif;
                $idProject = $this -> tables['projectsstates'] -> idProject;
               
                $query = $db -> getQuery(true);
                $query -> update('#__elg_ergon_projects_projectsstates')
                        -> set('idProjectStepState= (case idProjectStepState when 5 then 6 when 6 then 6  when 1 then 4 when 4 then 4 else 3 end)')
                        -> where('idProjectStep= 2 and id < ' . $id  . ' and idProject = ' . $idProject);
                $db->setQuery($query);
                $db->execute();
                $query->clear();
                $query -> update('#__elg_ergon_projects_projectsstates')
                        -> set('idProjectStepState=3')
                        -> where('idProjectStep= 1 and id < ' . $id  . ' and idProject = ' . $idProject);
                $db->execute();
                if ( $this -> tables['projectsstates'] -> idProjectStepState == 4):
                    $this -> tables['projectsstates'] -> id = null;
                    $this -> tables['projectsstates'] -> stateComments = $tmpComments;
                    $this -> tables['projectsstates'] -> idProjectStepState = 1;
                    $this -> tables['projectsstates'] -> stateDate = $tmpDate;
                    $this -> tables['projectsstates'] -> store();
                endif;
            endif;
        else: // is edit
            $this -> tables['projectsstates'] -> id  = $state -> get('id');
            $dt = DateTime::createFromFormat('d/m/Y H:i', $this -> tables['projectsstates'] -> stateDate);
            $this -> tables['projectsstates'] -> stateDate = $dt -> format('Y-m-d H:i:s');
            $this -> tables['projectsstates'] -> store();
        endif;
        $idOldSalesMan = $db -> setQuery('select ifNull(idSalesMan, 0) as idOldSalesMan from #__elg_ergon_projects where id = ' . $this -> tables['projectsstates'] -> idProject ) -> loadResult();
        if ($idOldSalesMan == 0 &&  DataUtils::isSalesMan() ):
            $this -> tables['projects'] -> idSalesMan = JFactory::getUser() -> id;
        elseif (! isset( $this -> tables['projects'] -> idSalesMan ) ||  $this -> tables['projects'] -> idSalesMan == 0): //session conflict partially
            $this -> tables['projects'] -> idSalesMan = $idOldSalesMan;    
        endif;
        $this -> tables['projects'] -> id = $this -> tables['projectsstates'] -> idProject;
        $this -> tables['projects'] -> store();
        $this -> tables['projects'] -> load();
        if (($this -> tables['projects'] -> idProjectType == 16 || $this -> tables['projects'] -> idProjectType == 17) && $idOldSalesMan != $this -> tables['projects'] -> idSalesMan ):
            $this -> notifySalesMan($db, $this -> tables['projects']);
        endif;
    }
    
    private function notifySalesMan($db, $tbProject)
    {
        include_once JPATH_COMPONENT_SITE . '/models/notifier.php';
        $notifyData = new stdClass();
        $notifyData -> idType = $tbProject -> idProjectType;
        $notifyData -> db = $db;
        $notifyData -> idUser = $tbProject -> idSalesMan;
        $notifyData -> idProject = $tbProject -> id;
        $notifier = new ElgNotifier( $notifyData );
        $notifier -> notify();
    }
}