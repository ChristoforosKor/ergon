<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPartnerEdit extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $id= $state->get('id', 0);
        $data = new stdClass();
        $table = JTable::getInstance('partner', 'Table');
        $form['partner'] = JForm::getInstance('partner', Utils::getDefaultFormPath() .'/partner.xml');
        if($id > 0)
        {
            $table->load($id);
            $form['partner']->bind($table);
        }
        $state->set('forms', $form);
        
     
        $state->set('data', $data);
        return $state;
    }
}
?>