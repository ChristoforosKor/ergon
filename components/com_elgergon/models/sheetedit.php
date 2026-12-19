<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Sheet edit html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelSheetEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
      
        $data = new stdClass();
        $form = array();
        $form['sheet'] = JForm::getInstance('sheet', Utils::getDefaultFormPath() .'/sheet.xml');
        $form['proposal'] = JForm::getInstance('proposal', Utils::getDefaultFormPath() .'/proposal.xml');
        //$table = JTable::getInstance('proposal','Table');
        $table2 = JTable::getInstance('sheet','Table');
        $id = $state->get('id');
        
        $idProjectState = $state->get('idProjectState', 0);
        if($id > 0 ) {
            
            $table2->load($id);
            $form['sheet']->bind($table2);
            //$idProposal = $table2->idProposal;
           // $table->load($idProposal);
           // $form['proposal']->bind($table);
        }
        else 
        {
           // $form['proposal']->setValue('idProjectState', null, $idProjectState);
            $form['sheet']->setValue('idProjectState', null, $idProjectState);
        }
        $idProject = $state->get('idProject', 0);
        $form['sheet']->setValue('idProject', null, $idProject);
        //$form['proposal']->setValue('idProject', null, $idProject);
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}
?>