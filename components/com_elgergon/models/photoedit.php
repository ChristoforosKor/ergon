<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Photo edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelPhotoEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
        $form['photo'] = JForm::getInstance('photo', Utils::getDefaultFormPath() .'/photo.xml');
        $id = $state->get('id');
     
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $data->set1 = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        if( $id > 0 ) {
            $table = JTable::getInstance('photos','Table');
            $table->load($id);
            $form['photo']->bind($table);
        }
      
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}
?>