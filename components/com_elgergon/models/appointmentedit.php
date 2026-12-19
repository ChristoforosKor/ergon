<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Appointment edit item html view.
  * @package e-logism.ergon.
  * @subpackage site.models.
  * @author Christoforos J. Korifidis.
  * 
  * @version 1.0
  */
 
        
  class ElgergonModelAppointmentEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $table = JTable::getInstance('projectsstates','Table');
        $id = $state->get('idProjectState');
        $db = $this->getDb();
        $extraData = array();
        if( $id > 0 ):
            $table->load($id);
            $state->set('data', $table);
            if($table->idProjectStep == 47):
                $extraData = DataUtils::getTechExtraData($db, $id);
            endif;
        endif;
        
        $state -> set('extraData', $extraData);
        $form = array();
        $form['projectstate'] = JForm::getInstance('projectstateappointment', Utils::getDefaultFormPath() .'/projectstate.xml');
        $form['appointment'] = JForm::getInstance('appointment', Utils::getDefaultFormPath() .'/appointment.xml');
        $form['projectstate'] -> bind($state -> get('data'));
        
        $form['call'] = JForm::getInstance('call', Utils::getDefaultFormPath() .'/call.xml');
       
        $query = $db -> getQuery(true);
        $db -> setQuery($query);
        $projectHead = DataUtils::getProjectHead($db, $query, $table -> idProject);
        $state -> set('idProjectType', DataUtils::getProjectType($db, $table -> idProject));
        $state -> set('projectHead', $projectHead); 
        $idSalesMan = $db -> setQuery("select idSalesMan from #__elg_ergon_projects where id = $table->idProject") -> loadResult();
        $form['appointment'] -> setValue ('idSalesMan', null, $idSalesMan);
        $state->set('forms',$form);
        return $state;
    }
}