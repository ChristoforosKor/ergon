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
  class ElgergonModelCustomerProjectEdit extends JModelDatabase{ 
       
    function getState() {
        $dataUtils = new DataUtils();
        $data = new stdClass();
        $state = parent::getState();
        $forms = array();
        $forms['customer'] = JForm::getInstance('customer', Utils::getDefaultFormPath() .'/customer.xml');
        
        $forms['project'] = JForm::getInstance('project', Utils::getDefaultFormPath() .'/project.xml');
        $JFormFieldSQL = $forms['project'] -> getField( 'idProjectType' );
        $JFormFieldSQL -> setForm(   $forms['project'] );
        $projectTypesIds = $dataUtils -> getSalesManProjectTypes( JFactory::getUser() );
        if ( count ( $projectTypesIds ) > 0 ):
            $forms['project'] ->setFieldAttribute ( 'idProjectType', 'query', "select id, projectType from #__elg_ergon_projecttypes where id in (" . implode(',', $projectTypesIds ). ")  order by ordering ");
        else:
            $forms['project'] ->setFieldAttribute ( 'idProjectType', 'type', 'list');
        endif;
        $forms['projectstate'] = JForm::getInstance('projectstate', Utils::getDefaultFormPath() .'/projectstate.xml');
        $state->set('forms',$forms);
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $query->select("id, municipality, idCounty")->from("#__elg_geo_municipalities")->order('idCounty, municipality');
        $db->setQuery($query);
        $state->set('municipalities', $db->loadRowList());
        $state->set('data', $data);
        return $state;
    }
}