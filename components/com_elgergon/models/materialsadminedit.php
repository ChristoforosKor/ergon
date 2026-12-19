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
 
        
class ElgergonModelMaterialsAdminEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
        $form['materials'] = JForm::getInstance('materials', Utils::getDefaultFormPath() .'/materials.xml');
        $table = JTable::getInstance('material');
        $id = $state->get('id');
        if($id > 0 ):
            $table->load($id);
            $data->materialsadmin = $table;
            $form['materials']->bind($table);
        endif;       
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}