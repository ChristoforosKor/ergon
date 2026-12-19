<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Thermal Face edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelDataThermalFaceEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
                                                                                                                    
        $form['datathermalface'] = JForm::getInstance('datathermalface', Utils::getDefaultFormPath() .'/datathermalface.xml');
        $form['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        $form['hypsometry'] = JForm::getInstance('hypsometryface', Utils::getDefaultFormPath() .'/hyspometry.xml');
        $form['datafooter'] = JForm::getInstance('datafooterthermalface', Utils::getDefaultFormPath() .'/datafooter.xml');
        $form['datathermalcommon'] = JForm::getInstance('datathermalcommon', Utils::getDefaultFormPath() .'/datathermalcommon.xml');
        $idProjectState = $state->get('idProjectState');
       
        if( $idProjectState > 0 ) {
            $table = JTable::getInstance('datathermalfaces','Table');
            
            $table->load(array('idProjectState'=>$idProjectState));
             $table->appointmentDate = date('d/m/Y H:i', strtotime(($table->appointmentDate == null ? date('Y-m-d'):$table->appointmentDate ))); //   ( , );
            $table->appointmentDateTo = date('d/m/Y H:i', strtotime(($table->appointmentDateTo == null ? date('Y-m-d'):$table->appointmentDateTo )));
            $table2 = JTable::getInstance('projectsstates','Table');
            $tableThermalCommon = JTable::getInstance('datathermalcommon' );
            $table2->load($idProjectState);
            $tableThermalCommon -> load( $idProjectState );
            $data->projectState = $table2;
            $form['projectstate']->bind($table2);
            $form['datafooter']->bind($table);
            $form['datathermalcommon']->bind( $tableThermalCommon );
            $form['datafooter']->setValue('stateComments', null, '');
            $id = $table->id;
            if($id >0)
            {
                $db = $this->getDb();
                $query = $db->getQuery(true);
                $query->select("idBuildingDetail")  
                ->from("#__elg_ergon_thermalfaces_buildingdetails tbd")
                ->where(" idThermalFace = " . $id);
                $db->setQuery($query);
                $table->idBuildingDetails = $db->loadColumn();
                $query->clear();
                $query->select("idFaceElement")  
                ->from("#__elg_ergon_thermalfaces_faceelements")
                ->where(" idThermalFace = " . $id);
                $table->idFaceElements = $db->loadColumn();
                $query->clear();
                $query->select("idPadRank")  
                ->from("#__elg_ergon_thermalfaces_padranks")
                ->where(" idThermalFace = " . $id);
                $table->idPadRanks = $db->loadColumn();
                $query->clear();
                $query->select("idScaffolding")  
                ->from("#__elg_ergon_thermalfaces_scaffoldings")
                ->where(" idThermalFace = " . $id);
                $table->idScaffoldings = $db->loadColumn();
            $query->clear();
           
            $dataHypsometries = DataUtils::getHypsometries($db, $idProjectState);
            
            $lType = "";
            foreach($dataHypsometries as $item)
            {
                if($item->idHypsometryType != $lType)
                {
                    $lType = $item->idHypsometryType;
                    if($lType != "")
                    {
                      utils::getHypsometriesNL($item->hypsometries, $item->equations, $item->idHypsometryType, $form['hypsometry']);
                    }
                }
            }
            unset($item);
            }
            
            $form['datathermalface']->bind($table);
          
        }
        $db = $this->getDb();
        $query= $db->getQuery(true);
        $data->idNextStep = dataUtils::getIdNextStep($db, $query, $idProjectState);
       // $data->nextSteps = dataUtils::getNextSteps($db, $query, 2);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}
?>