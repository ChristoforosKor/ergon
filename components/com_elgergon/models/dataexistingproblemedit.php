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
 
        
  class ElgergonModelDataExistingProblemEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
        $form['dataexistingproblem'] = JForm::getInstance('existingproblem', Utils::getDefaultFormPath() .'/dataexistingproblem.xml');
        $form['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        $form['datafooter'] = JForm::getInstance('datafootergutter', Utils::getDefaultFormPath() .'/datafooter.xml');
        $table = JTable::getInstance('dataexistingproblem', 'Table');
        $idProjectState = $state->get('idProjectState');
       
        if(  $idProjectState > 0 ) {
            $table->load(array('idProjectState'=>$idProjectState));
            $table->idProjectState = $idProjectState;
            $data->dataExistingProblem = $table;
            $table2 = JTable::getInstance('projectsstates','Table');
            $table2->load($idProjectState);
            $data->projectState = $table2;
            $form['projectstate']->bind($table2);
            $form['dataexistingproblem']->bind($table);
            $form['datafooter']->bind($table2);
            $form['datafooter']->setValue('stateComments', null, '');
        }
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}
?>