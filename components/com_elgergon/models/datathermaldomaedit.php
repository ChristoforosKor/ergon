<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Thermal doma edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelDataThermalDomaEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
                                                                                                                    
        $form['datathermaldoma'] = JForm::getInstance('datathermaldoma', Utils::getDefaultFormPath() .'/datathermaldoma.xml');
        $form['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        $form['hypsometry'] = JForm::getInstance('hypsometry', Utils::getDefaultFormPath() .'/hyspometry.xml');
        $form['datafooter'] = JForm::getInstance('datafooterthermaldoma', Utils::getDefaultFormPath() .'/datafooter.xml');
         $form['datathermalcommon'] = JForm::getInstance('datathermalcommon', Utils::getDefaultFormPath() .'/datathermalcommon.xml');
        $idProjectState = $state->get('idProjectState');
        $db = $this->getDb();
        $query= $db->getQuery(true);
        if( $idProjectState > 0 ) {
            $table = JTable::getInstance('datathermaldoma','Table');
            $table->load(array('idProjectState'=>$idProjectState));
            //$dbg = $table->appointmentDate== null ? date():$table->appointmentDate;
            $table->appointmentDate = date('d/m/Y H:i', strtotime(($table->appointmentDate == null ? date('Y-m-d'):$table->appointmentDate ))); //   ( , );
            $table->appointmentDateTo = date('d/m/Y H:i', strtotime(($table->appointmentDateTo == null ? date('Y-m-d'):$table->appointmentDateTo )));
            
            
            $table2 = JTable::getInstance('projectsstates','Table');
            $table2->load($idProjectState);
            $data->projectState = $table2;
            $tableThermalCommon = JTable::getInstance('datathermalcommon' );
            $tableThermalCommon -> load( $idProjectState );
            $form['datathermalcommon']->bind( $tableThermalCommon );
            $form['datathermaldoma']->bind($table);
            $form['projectstate']->bind($table2);
            $form['datafooter']->bind($table);
            $form['datafooter']->bind($table2);
            $form['datafooter']->setValue('stateComments', null, '');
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
        
        
        //$query->clear();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $data->idNextStep = dataUtils::getIdNextStep($db, $query, $idProjectState);
        //$data->nextSteps = dataUtils::getNextSteps($db, $query, 2);
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
    
    
}
?>