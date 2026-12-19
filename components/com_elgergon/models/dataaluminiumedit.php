<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 use Joomla\CMS\Table\Table;
 /**
  * Appointment edit item html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelDataAluminiumEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
        $form['dataaluminium'] = JForm::getInstance('dataaluminium', Utils::getDefaultFormPath() .'/dataaluminium.xml');
        $form['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        $form['datafooter'] = JForm::getInstance('datafooteraluminium', Utils::getDefaultFormPath() .'/datafooter.xml');
        $form['datathermalcommon'] = JForm::getInstance('datathermalcommon', Utils::getDefaultFormPath() .'/datathermalcommon.xml');
        $table = Table::getInstance('dataaluminium');
        $idProjectState = $state->get('idProjectState');
       
        if(  $idProjectState > 0 ) {
            $table->load(array('idProjectState'=>$idProjectState));
            $data-> aluminium = $table;
            $table->appointmentDate = date('d/m/Y H:i', strtotime(($table->appointmentDate == null ? date('Y-m-d'):$table->appointmentDate ))); //   ( , );
            $table->appointmentDateTo = date('d/m/Y H:i', strtotime(($table->appointmentDateTo == null ? date('Y-m-d'):$table->appointmentDateTo )));
            
            $table2 = JTable::getInstance('projectsstates','Table');
            $table2->load($idProjectState);
            $tableThermalCommon = JTable::getInstance('datathermalcommon' );
            $tableThermalCommon -> load( $idProjectState );
            $form['datathermalcommon']->bind( $tableThermalCommon );
            $data->projectState = $table2;
            $form['projectstate']->bind($table2);
            $form['datafooter']->bind($table);
            $form['datafooter']->bind($table2);
             $form['dataaluminium']->bind($table);
            $form['datafooter']->setValue('stateComments', null, '');
           $db = $this->getDb();
           $query = $db->getQuery(true);
//            $db->setQuery($query);
//            $dataHypsometries = DataUtils::getHypsometries($this->getDb(), $idProjectState);
//            $lType = "";
//            foreach($dataHypsometries as $item)
//            {
//                if($item->idHypsometryType != $lType)
//                {
//                    $lType = $item->idHypsometryType;
//                    if($lType != "")
//                    {
//                      utils::getHypsometriesNL($item->hypsometries, $item->equations, $item->idHypsometryType, $form['hypsometry']);
//                    }
//                }
//            }
//            unset($item);
            
        }
        
//        $query->clear();
//        $query->select('idObstacle')->from('#__elg_ergon_projectsstates_obstacles')->where('idProjectState=' . $idProjectState);
//        $db->setQuery($query);
//        $form['datagutter']->setValue('idGutterObstacle', null, $db->loadColumn());
        $form['dataaluminium'] -> setValue('idProjectState', null, $idProjectState); 
        $data->idNextStep = dataUtils::getIdNextStep($db, $query, $idProjectState);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
       
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}