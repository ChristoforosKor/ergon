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
 
        
  class ElgergonModelDataHotelEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
        $form['datahotel'] = JForm::getInstance('datahotel', Utils::getDefaultFormPath() .'/datahotel.xml');
        $form['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        //$form['hypsometry'] = JForm::getInstance('hypsometrygutter', Utils::getDefaultFormPath() .'/hyspometry.xml');
        $form['datafooter'] = JForm::getInstance('datafootergutter', Utils::getDefaultFormPath() .'/datafooter.xml');
        $table = JTable::getInstance('datahotel','Table');
        $idProjectState = $state->get('idProjectState');
       
        if(  $idProjectState > 0 ) {
            $table->load(array('idProjectState'=>$idProjectState));
            $data-> natGaz = $table;
            $table->appointmentDate = date('d/m/Y H:i', strtotime(($table->appointmentDate == null ? date('Y-m-d'):$table->appointmentDate ))); //   ( , );
            $table->appointmentDateTo = date('d/m/Y H:i', strtotime(($table->appointmentDateTo == null ? date('Y-m-d'):$table->appointmentDateTo )));
            
            $table2 = JTable::getInstance('projectsstates','Table');
            $table2->load($idProjectState);
            $data->projectState = $table2;
            $form['projectstate']->bind($table2);
            $form['datafooter']->bind($table);
            $form['datafooter']->bind($table2);
             $form['datahotel']->bind($table);
            $form['datafooter']->setValue('stateComments', null, '');
           $db = $this->getDb();
           $query = $db->getQuery(true);
            
        }

        $form['datahotel'] -> setValue('idProjectState', null, $idProjectState); 
        $data->idNextStep = dataUtils::getIdNextStep($db, $query, $idProjectState);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
       
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}