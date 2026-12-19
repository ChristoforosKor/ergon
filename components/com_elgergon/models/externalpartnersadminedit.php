<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Phone call edit item html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelExternalPartnersAdminEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
      
        $data = new stdClass();
        $form = array();
        $form['externalpartner'] = JForm::getInstance('externalpartner', Utils::getDefaultFormPath() .'/externalpartner.xml');
        $table = JTable::getInstance('externalpartner');
        $id = $state->get('id');
        if($id > 0 ) {
            $table->load($id);
            $data->externalpartneradmin = $table;
            $form['externalpartner']->bind($table);
        }
       
        
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}
