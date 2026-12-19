<?php
/*------------------------------------------------------------------------
# com_elgergasia - e-logism job agency application
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/

defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/models/datautils.php';
class ElgergonModelCustomer extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $idCustomer = $state->get('id');
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query  ->select('c.id, u.'. $db->quoteName('name') . ' as registarName, ct.communicationTool, it.informationTool,
c.firstname, c.surname, pr.profession, 
 cc.county, mn.municipality, c.address,
c.telephone, c.mobile, c.email, c.dateCreated, c.discreteTitle, c.IDNo, c.authorityOfID, vatNo, taxOffice, zipCode, fatherName ')
                ->from('haedf_elg_ergon_customers c')
                ->innerJoin('haedf_users u on c.idUser = u.id and c.id = ' . $state->get('id', 0))
                ->leftJoin('haedf_elg_ergon_communicationtools ct on c.idCommunicationTool = ct.id')
                ->leftJoin('haedf_elg_ergon_informationtools it on c.idInformationTool = it.id')
                ->leftJoin('haedf_elg_ergon_profession pr on c.idProfession = pr.id')
                 ->leftJoin('haedf_elg_geo_municipalities mn on c.idMunicipality = mn.id')
                ->leftJoin('haedf_elg_geo_counties cc on c.idCounty = cc.id');
        $db->setQuery($query);
        $dataCustomer = $db->loadObject();
        $data->set1 = ($dataCustomer == null ? DataUtils::getNullCustomer(): $dataCustomer);
         $query->clear();
        $query->select('p.id, pt.projectType, cp.county, mn.municipality, p.projectAddress')
        ->from('#__elg_ergon_projects p')
        ->innerJoin ('#__elg_ergon_projecttypes pt on p.idProjectType = pt.id')
        ->innerJoin('haedf_elg_geo_counties cp on p.idProjectCounty = cp.id')
        ->leftJoin('haedf_elg_geo_municipalities mn on p.idMunicipalityProject = mn.id')
        ->where('p.idCustomer = ' . $idCustomer );
        $db->setQuery($query);
        $dataChildren = $db->loadObjectList();
        $data->set2 = ($dataChildren == null? array(): $dataChildren);
        
        $query->clear();
        $query->select(" jpa.idProject, jpa.idProjectState, prt.projectType, jpa.idProjectState, sum(amount) as amount, (jd.cost + jd.costvat) as cost")
                ->from("#__elg_ergon_projectstates_jobdeals_payments jpa")
                ->innerJoin("#__elg_ergon_projects pr on jpa.idProject = pr.id")
                ->innerJoin("#__elg_ergon_projectstates_jobdeals jd on jpa.idJobdeal = jd.id")
                ->innerJoin("#__elg_ergon_paymenttypes pt on jpa.idPaymentType = pt.id ")
                ->innerJoin ("#__elg_ergon_projecttypes prt on pr.idProjectType = prt.id")
                ->where("pr.idCustomer = " . $idCustomer)
                ->group("pr.idCustomer, jpa.idProjectState, prt.projectType, jpa.idProjectState, jd.cost, jd.costvat")
                ->order("projectType");
        $db->setQuery($query);
        //echo $query->dump();
        $data->set3 = $db->loadObjectList();
        $state->set('data', $data);
        return $state;
    }
}
?>