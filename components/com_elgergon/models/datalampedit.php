<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Appointment edit item html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelDataLampEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $form = [];
        $form['datalamp'] = JForm::getInstance('datalamp', Utils::getDefaultFormPath() .'/datalamp.xml');
        $form['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        $form['datafooter'] = JForm::getInstance('datafootergutter', Utils::getDefaultFormPath() .'/datafooter.xml');
        $table = JTable::getInstance('dataLamp','Table');
        $idProjectState = $state->get('idProjectState');
       
        if(  $idProjectState > 0 ) {
            $table->load(array('idProjectState'=>$idProjectState));
            $data->dataTable = $table;
            $table->appointmentDate = date('d/m/Y H:i', strtotime(($table->appointmentDate == null ? date('Y-m-d'):$table->appointmentDate ))); //   ( , );
            $table->appointmentDateTo = date('d/m/Y H:i', strtotime(($table->appointmentDateTo == null ? date('Y-m-d'):$table->appointmentDateTo )));
            $table -> idProjectState = $idProjectState; 
            $table2 = JTable::getInstance('projectsstates','Table');
            $table2->load($idProjectState);
            $data->projectState = $table2;
            $form['projectstate'] -> bind($table2);
            $form['datafooter'] -> bind($table);
            $form['datafooter'] -> bind($table2);
            $form['datalamp'] -> bind($table);
            if ($form['datalamp'] -> getValue('wattCost', null, 0) == 0):
                $form['datalamp'] -> setValue('wattCost', '');
            endif;
            $form['datafooter'] -> setValue('stateComments', null, '');
           
            
        }
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $data->idNextStep = dataUtils::getIdNextStep($db, $query, $idProjectState);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $data -> lampOptions =  implode('',array_map(['ElgergonModelDataLampEdit','lamp2HtmlOpt'], $this -> getNewLamps($db)));
        $data -> storedData = $this ->getStoredData($db, $idProjectState);
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
    
    private function getNewLamps($db) {
        return $db -> setQuery("select m.id, concat('(', m.code, ')', m.material) as code from #__elg_ergon_material m inner join #__elg_ergon_material_projecttype pt on m.id = pt.idMaterial and pt.idProjectType = 16") -> loadRowList();
    }
    
    private function lamp2HtmlOpt($val) {
        return '<option value="' . $val[0] . '">' . $val[1] . '</option>';
    }
    
    private function getStoredData($db, $idProjectState)
    {
        return $db -> setQuery("select d.id, ifNull(dt.idAreaSection, 0) as idAreaSection, ifNull(dt.areaSection, '') as areaSection, ifNull(dt.oldLamp, '') as oldLamp, ifNull(dt.idNewLamp, 0) as idNewLamp,  ifNull(hourperday, '') as hourperday, ifNull(dayperyear, '') as dayperyear, ifNull(oldWatt, '') as oldWatt, ifNull(newWatt, '') as newWatt, ifNull(lampBase, '') as lampBase, ifNull(quantity, '') as quantity
                        from haedf_elg_ergon_projectstates_data_lamp d
                        left join haedf_elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp
                        where idProjectState = $idProjectState 
                        order by idAreaSection") -> loadAssocList();
    }
}