<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Appointment edit item html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelDataThermalPumpEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
        $form['datathermalpump'] = JForm::getInstance('datathermalpump', Utils::getDefaultFormPath() .'/datathermalpump.xml');
       
        $form['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        
        $form['datafooter'] = JForm::getInstance('datafootergutter', Utils::getDefaultFormPath() .'/datafooter.xml');
        $form['datathermalcommon'] = JForm::getInstance('datathermalcommon', Utils::getDefaultFormPath() .'/datathermalcommon.xml');
        $table = JTable::getInstance('datathermalpump');
        $idProjectState = $state->get('idProjectState');
       
        if(  $idProjectState > 0 ) {
            $table->load(array('idProjectState'=>$idProjectState));
            $data->thermalpump = $table;
            $table->appointmentDate = date('d/m/Y H:i', strtotime(($table->appointmentDate == null ? date('Y-m-d'):$table->appointmentDate ))); //   ( , );
            $table->appointmentDateTo = date('d/m/Y H:i', strtotime(($table->appointmentDateTo == null ? date('Y-m-d'):$table->appointmentDateTo )));
            
            $table2 = JTable::getInstance('projectsstates','Table');
            $table2->load($idProjectState);
            $data->projectState = $table2;
             $tableThermalCommon = JTable::getInstance('datathermalcommon' );
            $tableThermalCommon -> load( $idProjectState );
            $form['datathermalcommon']->bind( $tableThermalCommon );
            $form['projectstate']->bind($table2);
            $form['datafooter']->bind($table);
            $form['datafooter']->bind($table2);
             $form['datathermalpump']->bind($table);
            $form['datafooter']->setValue('stateComments', null, '');
           $db = $this->getDb();
           $query = $db->getQuery(true);
            $query -> select('id, type, area, capacity, price_double, price_triple') -> from ('#__elg_thermalpump') ;
            $data -> prices =  $db -> setQuery( $query ) -> loadAssocList();
        }
        $form['datathermalpump'] -> setValue('idProjectState', null, $idProjectState); 
        $data->idNextStep = dataUtils::getIdNextStep($db, $query, $idProjectState);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
       
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}