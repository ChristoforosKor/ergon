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
 
        
  class ElgergonModelDataThermalCheckEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
        $form['datathermalcheck'] = JForm::getInstance('datathermalcheck', Utils::getDefaultFormPath() .'/datathermalcheck.xml');
        $form['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        //$form['hypsometry'] = JForm::getInstance('hypsometrygutter', Utils::getDefaultFormPath() .'/hyspometry.xml');
        $form['datafooter'] = JForm::getInstance('datafootergutter', Utils::getDefaultFormPath() .'/datafooter.xml');
        $table = JTable::getInstance('datathermalcheck','Table');
        $idProjectState = $state->get('idProjectState');
       
                exit;
        if(  $idProjectState > 0 ) {
            $table->load(array('idProjectState'=>$idProjectState));
           
            $table->appointmentDate = date('d/m/Y H:i', strtotime(($table->appointmentDate == null ? date('Y-m-d'):$table->appointmentDate ))); //   ( , );
            $table->appointmentDateTo = date('d/m/Y H:i', strtotime(($table->appointmentDateTo == null ? date('Y-m-d'):$table->appointmentDateTo )));
            
            $table2 = JTable::getInstance('projectsstates','Table');
            $table2->load($idProjectState);
            $data->projectState = $table2;
            $form['projectstate']->bind($table2);
            $form['datafooter']->bind($table);
            $form['datafooter']->bind($table2);
             $form['datathermalcheck']->bind($table);
            $form['datafooter']->setValue('stateComments', null, '');
           $db = $this->getDb();
           $query = $db->getQuery(true);
            
        }

        $form['datathermalcheck'] -> setValue('idProjectState', null, $idProjectState); 
        $data->idNextStep = dataUtils::getIdNextStep($db, $query, $idProjectState);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
       
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}