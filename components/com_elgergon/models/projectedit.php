<?php
/*------------------------------------------------------------------------
# com_elgergasia - e-logism's project managment
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';       
  class ElgergonModelProjectEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data= new stdClass();
        $row = JTable::getInstance('projects','Table');
        $row2 = JTable::getInstance('projectsstates','Table');
        $id = $state->get('id');
        if( $id > 0 ) {
            $row->load($id);
            $row2->load(array('idProject'=>$row->id));
        }
        $data->dataProject = $row;
        $data->dataProjectState = $row2;
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $query->select("id, externalPartner as name")->from("#__elg_ergon_externalpartners")->where("idPartnerType = 1");
        $db->setQuery($query);
        $data->bankContact = $db->loadObjectList();
       
        $form['project'] = JForm::getInstance('project', Utils::getDefaultFormPath() .'/project.xml');
        $form['projectstate'] = JForm::getInstance('projectsstates', Utils::getDefaultFormPath() .'/projectstate.xml');
        $data->dataProjectState->stateDate = CommonUtils::getDateFormated($data->dataProjectState->stateDate, 'Y-m-d'); 
        $form['project']->bind($data->dataProject);
        $form['projectstate']->bind($data->dataProjectState);
        $state->set('forms',$form);
        $query->clear();
        $query->select("id, municipality, idCounty")->from("#__elg_geo_municipalities")->order('idCounty, municipality');
        $db->setQuery($query);
        $state->set('municipalities', $db->loadRowList());
        $query->clear();
        $query->select("concat(idDay,',',idHour)")->from("#__elg_ergon_project_visithours")->where("idProject=" . $id)->order('idDay, idDay');
        $db->setQuery($query);
        $data->visithours = $db->loadRowList();
        $query->clear();
        $query->select("id, concat(inspectorName, ' ', inspectorAddress, ' ', inspectorPhone) as inspectorName")->from("#__elg_energy_inspectors")->where("id=" . ($data->dataProject->idEnergyInspector == null ? 0 : $data->dataProject->idEnergyInspector) );
        $data->energyInspector = $db->loadObject();
        $query -> clear();
        $query -> select('project_id, financial_id, financial_property_id, financial_property_extra_value')
                -> from ( "#__elg_ergon_project_financial_rel")
                -> where ("project_id = " . $id);
        $financialDetails = $db -> loadRowList();
        
       // $financialOptions = [];
        forEach( $financialDetails as $item ):       
            if ( $form['project'] ->getFieldAttribute( 'financial_id_' . $item[1], 'type') === 'radio' ):
                $form['project'] -> setValue ( 'financial_id_' . $item[1] , null,  $item[1]);
            elseif ( $item[1] === '14'):
                $form['project'] -> setValue ( 'financial_id_' . $item[1], null, json_decode( $item[3] ) );
            else:
                $form['project'] -> setValue ( 'financial_id_' . $item[1] , null,  $item[2]);
            endif;
            
            $form['project'] -> setValue ('financial_property_extra_value_' . $item[1] , null,  $item[3]);
             
        endforeach;
      
        unset($item);
        $financial_property_ids = [];
        foreach( $financialDetails as $item ):
            $financial_property_ids[ $item[1] ] = $item[2];
        endforeach;
        unset($item);
        if ( isset($financial_property_ids[ 2 ] )) {
            $form['project'] -> setValue ('financial_property_id', null, null /*$financial_property_ids[ 2 ]*/ );
        }
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('id', 0));
        $state->set('data', $data);
        return $state;
    }
    
    
}