<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Stamped Floor edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelDataStampedEdit extends JModelDatabase{ 
       
    function getState() {
        $db = $this->getDb();
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
        $form['datastamped'] = JForm::getInstance('datastamped', Utils::getDefaultFormPath() .'/datastamped.xml');
        $form['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        $form['datafooter'] = JForm::getInstance('datafooterstamped', Utils::getDefaultFormPath() .'/datafooter.xml');
        $form['datathermalcommon'] = JForm::getInstance('datathermalcommon', Utils::getDefaultFormPath() .'/datathermalcommon.xml');
        $table = JTable::getInstance('datastamped','Table');
        $idProjectState = $state->get('idProjectState');
        
        if( $idProjectState > 0 ) {
            $table->load(array('idProjectState'=> $idProjectState));
            //$data->dataStamped = $table;
            $form['datastamped']->bind($table);
            $table2 = JTable::getInstance('projectsstates','Table');
            $table2->load($idProjectState);
            $data->projectState = $table2;
            $table->appointmentDate = date('d/m/Y H:i', strtotime(($table->appointmentDate == null ? date('Y-m-d'):$table->appointmentDate ))); //   ( , );
            $table->appointmentDateTo = date('d/m/Y H:i', strtotime(($table->appointmentDateTo == null ? date('Y-m-d'):$table->appointmentDateTo )));
            $form['datafooter']->bind($table);
            $form['datafooter']->bind($table2);
            $form['projectstate']->bind($table2);
            $form['datafooter']->setValue('stateComments', null, '');
            
            $tableThermalCommon = JTable::getInstance('datathermalcommon' );
            $tableThermalCommon -> load( $idProjectState );
            $form['datathermalcommon']->bind( $tableThermalCommon );
            
            $dataHypsometries = DataUtils::getHypsometries($db, $idProjectState);
            $lType = "";
            foreach($dataHypsometries as $item)
            {
                if($item->idHypsometryType != $lType)
                {
                    $lType = $item->idHypsometryType;
                    if($lType != "")
                    {
                      utils::getHypsometriesNL($item->hypsometries, $item->equations, $item->idHypsometryType, $form['datastamped']);
                    }
                }
            }
//            $db = $this->getDb();
//            $query= $db->getQuery(true);
//            $query->select("id, idProjectState, hypsometry")
//                ->from("#__elg_ergon_projectstates_hypsometries")
//                ->where("idProjectState = " . $idProjectState . " and idHypsometryType =1 ");
//            $db->setQuery($query);
//            $data->hypsometriesi = $db->loadObjectList();
            $query = $db->getQuery();
            //$data->nextSteps = dataUtils::getNextSteps($db, $query, 2);
            $data->idNextStep = dataUtils::getIdNextStep($db, $query, $idProjectState);
            
            $table2 = JTable::getInstance('projectsstates','Table');
            $table2->load($idProjectState);
            $data->projectState = $table2;
            $form['projectstate']->bind($table2);
        }
        else
        {
            $data->hypsometriesi = array();
            $data->nextSteps = array();
            $data->idNextStep = 0;
        }
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $state->set('data',$data);
        $state->set('forms',$form);
        return $state;
    }
}
?>