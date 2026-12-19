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
 defined( '_JEXEC' ) or die( 'Restricted access' );
        
  class ElgergonModelProjectStateEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $table = JTable::getInstance('projectsstates','Table');
        $id = $state->get('idProjectState');
        $form = array();
        $form['projectstate'] = JForm::getInstance('projectstateappointment', Utils::getDefaultFormPath() .'/projectstate.xml');
        if( $id > 0 ) {
            $table->load($id);
           // $state->set('data', $table);
           $form['projectstate']->bind($table);
        }
        
        //$form['appointment'] = JForm::getInstance('appointment', Utils::getDefaultFormPath() .'/appointment.xml');
        
        $form['call'] = JForm::getInstance('call', Utils::getDefaultFormPath() .'/call.xml');
        $state->set('forms',$form);
        return $state;
    }
}
?>