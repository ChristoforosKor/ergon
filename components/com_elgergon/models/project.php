 <?php
/**
 * e-lgism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once __DIR__ . '/datautils.php';
 /**
  * Project item model.
  * @package e-logism.joomla;
  * @subpackage ergon.models
  * @author Christoforos J. Korifidis
  * 
  */


class ElgergonModelproject extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $idProject = $state->get('id');
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $query->select("p.id, p.idProjectType, c.id as idCustomer, concat(c.surname, ' ', c.firstname) as fullname, pr.profession, cc.county as customerCounty, 
            mnc.municipality as customerCity, c.address customerAddress,  cp.county, c.telephone, c.mobile, c.email,
        mn.municipality, p.projectAddress, pt.projectType, b.bank, fp.financialProgram, ei.inspectorName, 
        ci.customerInterest, pba.externalPartner as bankContact, pme.externalPartner as projectMechanic, pbu.externalPartner as projectBuilder, 
        ppm.externalPartner as projectPlateMan,
        prt.externalPartner as projectTileRoofMan, idProjectType, idFinancialProgram, u.name, uc.name as userCreated, inft.informationTool, p.idSalesMan")
        ->from('#__elg_ergon_projects p')
        ->innerJoin('#__elg_ergon_customers c  on p.idCustomer = c.id')
        ->innerJoin ('#__elg_ergon_projecttypes pt on p.idProjectType = pt.id')
        ->leftJoin('#__elg_banks b on p.idBank = b.id')
        ->leftJoin('#__elg_ergon_financialsprograms fp on p.idFinancialProgram = fp.id')
        ->leftJoin('#__elg_energy_inspectors ei on p.idEnergyInspector = ei.id')
        ->leftJoin('#__elg_ergon_customerinterests ci on p.idCustomerInterest = ci.id')
        ->innerJoin('#__elg_geo_counties cc on c.idCounty = cc.id')
        ->innerJoin('#__elg_geo_counties cp on p.idProjectCounty = cp.id')
        ->leftJoin('#__elg_geo_municipalities mn on p.idMunicipalityProject = mn.id')      
        ->leftJoin('#__elg_geo_municipalities mnc on c.idMunicipality = mnc.id') 
        ->leftJoin('#__elg_ergon_profession pr on c.idProfession = pr.id') 
        ->leftJoin('#__elg_ergon_externalpartners pba on p.idBankContact = pba.id') 
        ->leftJoin('#__elg_ergon_externalpartners pme on p.idProjectMechanic = pme.id') 
        ->leftJoin('#__elg_ergon_externalpartners pbu on p.idProjectBuilder = pbu.id') 
        ->leftJoin('#__elg_ergon_externalpartners ppm on p.idProjectPlateMan = ppm.id') 
        ->leftJoin('#__elg_ergon_externalpartners prt on p.idProjectTileRoofMan = prt.id') 
        ->leftJoin('#__users u on p.idSalesMan = u.id') 
        -> leftJoin ('#__users uc on p.idUserCreated = uc.id')
        -> leftJoin ('#__elg_ergon_informationtools inft on c.idInformationTool = inft.id')
        ->where('p.id = ' . $idProject);
   // echo $query->dump();
        $db->setQuery($query);
        $data = new stdClass();
        $dataProject = $db->loadObject();
        $data->dataProject = ($dataProject== null? DataUtils::getNullProject(): $dataProject );
        $cnt = $this -> getCustomerProjects( $db, $query, $dataProject -> idCustomer );
        $data -> projectsCount = $cnt;
        $query->clear();
        DataUtils::setProjectsLatestStatesFilter($query, $state->get('id'));
        $query->select('psd.id, idProject, ps.projectState, stateDate, stateComments ,idProjectStepState, idProjectStep, idProjectState')
                ->order('idProject');
        $db->setQuery($query);
        $dataProjectState = $db->loadObject();
        $data->dataProjectState = ($dataProjectState == null? DataUtils::getNullProjectState(): $dataProjectState);    
        
    
        
        
        
        $query->clear();
        $query->select('pst.id, pst.idProjectStep,  sst.stepState, st.projectStep, stateRecordedDate, stateDate, idProjectStepState, idProjectStep, 
            pst.idProjectState, idNextStep, projectState, ifNull(stateComments,\'\') as stateComments, '  . ( $dataProject -> idProjectType === '19' ?  ' ht.idProjectAssociation ' : '\'\'') . ' as idProjectAssociation' )
                ->from('#__elg_ergon_projects_projectsstates pst ')
                ->innerJoin('#__elg_ergon_stepstates sst on pst.idProjectStepState = sst.id ')
                ->innerJoin('#__elg_ergon_projects p on pst.idProject = p.id ')
                ->innerJoin('#__elg_ergon_projectsteps st on pst.idProjectStep = st.id')
                ->innerJoin('#__elg_ergon_projectstates prst on prst.id = pst.idProjectState');
                if ( $dataProject -> idProjectType === '19' ):
                    $query -> leftJoin('#__elg_ergon_projectstates_data_hotel ht on pst.id = ht.idProjectState and pst.idProjectStep ');
                endif;
                $query -> where('pst.idProject = ' . $idProject  )
                ->order('id desc');
        
     //   echo $query->dump();
        $db->setQuery($query);
        $data->dataAppointments = $db->loadObjectList(); 
        $data->calls = DataUtils::getCallsQuery($db, $idProject);
        $techData = array();
        foreach($data->dataAppointments as $item)
        {
            if($item->idProjectStep == 4)
            {
                $techData[] = $item->id;
            }
        }
        unset($item);
            
        if(count($techData) > 0)
        {
            $data->extraTechData = DataUtils::getTechExtraData($db, $techData);
            foreach($data->extraTechData as $item)
            {
                $hypsometries = DataUtils::getProjectTypeSums($db, $item->idProjectState, $data->dataProject->idProjectType);
                
            }
            unset($item);
        }
        else
        {
            $data->extraTechData = array();
        }
        
        $query -> clear();
        $query -> select('rel.project_id, fdp.financial_detail_property, fd.financial_detail, rel.financial_id, rel.financial_property_extra_value') 
                -> from ('#__elg_ergon_project_financial_rel rel')
                -> innerJoin ('#__elg_financial_detail fd on rel.financial_id = fd.id and rel.project_id = ' . $idProject )
                -> innerJoin ('#__elg_financial_detail_property fdp on rel.financial_property_id = fdp.id');
        $data -> financialProgramData = $db -> loadAssocList();
        $query -> clear();
        $query -> select('rel.financial_property_extra_value') 
                -> from ('#__elg_ergon_project_financial_rel rel ')
                -> where ('rel.project_id = ' . $idProject . '  and rel.financial_id = 14  ');
    
        $data14Val = $db -> loadResult();
   
        
        if ( $data14Val  != null ):
            $data14 = json_decode( $data14Val );
            if ( count( $data14 ) >  0 && is_array( $data14 ) ):
                $query -> clear();
                $query -> select ('financial_detail_property') -> from( '#__elg_financial_detail_property') -> where ( 'id in(' . implode(', ', $data14 ) . ' )' );
                $data -> financialProgramData14 = array_column( $db -> loadRowList(), 0);
            else:
                $data -> financialProgramData14 = [];
            endif;
        endif;  
        $query->clear();
        $query->select("concat(idDay,',',idHour)")->from("#__elg_ergon_project_visithours")->where("idProject=" . $idProject)->order('idDay, idDay');
        $db->setQuery($query);
          
        $data->visithours = $db->loadRowList();
        $filters =  DataUtils::getNullFilterMaterials();
        $filters->idProject = $idProject;
        $data->materials = DataUtils::materialsSum($db, $filters);
        $data->projectsSteps = DataUtils::getImplentationsSteps($db);
       
        $data->kefkods = DataUtils::getProjectKefKod($db, $idProject);
        
        $query->clear();
        $query->select('ap.idAfterSalesType, at.aftersalestype')->from('#__elg_ergon_aftersales_projecttypes ap')->innerJoin('#__elg_ergon_aftersalestypes at on at.id = ap.idAfterSalesType')->where('idProjectType in (select idProjectType from #__elg_ergon_projects where id = ' .$idProject  . ')');
        $db->setQuery($query);
        $afterSales = $db->loadObjectList();
       
        $tables = array();
        foreach($afterSales as $item) {
           
            switch($item->idAfterSalesType) {
                case 1 : $tables[] = array('#__elg_ergon_aftersales_drybasement', $item->idAfterSalesType);
                    break;
                case 2 : $tables[] = array('#__elg_ergon_aftersales_floorelevation', $item->idAfterSalesType);
                    break;
                case 3 : $tables[] = array('#__elg_ergon_aftersales_gutter', $item->idAfterSalesType);
                    break;
                case 4: $tables[] = array('#__elg_ergon_aftersales_protocol', $item->idAfterSalesType);
                    break;
                case 5: $tables[] = array('#__elg_ergon_aftersales_stampedfloor', $item->idAfterSalesType);
                    break;
                case 9:
                case 6: $tables[] = array('#__elg_ergon_aftersales_support', $item->idAfterSalesType);
                    break;
                case 7: $tables[] = array('#__elg_ergon_aftersales_thermalface', $item->idAfterSalesType);
            
            }
        }
        unset($item);
        $query->clear();
        if(count($tables) > 0) 
        {
            $i = 0;
            $union = '';
            $queryS = '';
            foreach($tables as $table)
            {
                $t = 'a' .$i;
                $queryS .= "$union select ifNull($t.id,0) as id, aft.afterSalesType, viewName from haedf_elg_ergon_projects_projectsstates ps
                    inner join #__elg_ergon_projects p on ps.idProject = p.id and p.id = $idProject   and idProjectStep = 90
                    inner join #__elg_ergon_projecttypes pt on p.idProjectType = pt.id 
                    inner join #__elg_ergon_aftersales_projecttypes ap on pt.id = ap.idProjectType and ap.idAfterSalesType = $table[1]
                    inner join #__elg_ergon_aftersalestypes aft on aft.id = ap.idAfterSalesType and ap.idAfterSalesType = $table[1]
                    left join $table[0]  $t  on  ps.id =  $t.idProjectState  and idProjectStep = 90 and idProject =  $idProject";
                $i ++;
                $union = " union ";
            }
            unset($table);
           //  echo  $queryS;
            $db->setQuery($queryS);
            $afterSalesData = $db->loadObjectList();
            $data->afterSalesData = $afterSalesData;
        }
        else {
            $data->afterSalesData =  array();
        }
        $db->setQuery($query);
        $proposals = DataUtils::getRankedProposalOfProject($db, $idProject);
        $data->proposals = $proposals;
        $query->clear();
        $query->select('f.financialProgram, fp.financialProgramState from haedf_elg_ergon_projects_projectsstates ps ')
        ->innerJoin('#__elg_ergon_financialprogramstate fp on ps.idFinancialProgramState = fp.id  and ps.idProject = ' . $idProject . ' and ps.idProjectStep = 7')
        ->innerJoin('#__elg_ergon_financialsprograms f on fp.idFinancialProgram = f.id');
        //$s = $query->dump();
        $db->setQuery($query);
        $financialData = $db->loadObject();
        $data->financialData = ($financialData == null ? DataUtils::getNullFinancialData() : $financialData);
        
        $query->clear();
        $query->select('distinct idProjectState')
                ->from('#__elg_ergon_projectstates_photos')
                ->where('idProjectState in (select id from haedf_elg_ergon_projects_projectsstates where idProject = ' . $idProject . ')')
                ;

        $data->implementationPhotos = $db->loadColumn(0);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
//        print_r($data);
        if($data->dataProject->idProjectType === 9 ):
			$data->isOnLastStep = isImplementationOnLastStep($db, $idProject);
		else:
			$data->isOnLastStep = false;
		endif;
		$state->set('data', $data);
        return $state;
    }
    
    private function getCustomerProjects( $db, $query, $idCustomer )
    {
        if ( $idCustomer > 0 ):
            $query -> clear();
            $query -> select( 'count(*) as cnt ') -> from ('#__elg_ergon_projects') -> where("idCustomer=$idCustomer");
            $db -> setQuery( $query );
            return $db -> loadResult();
        else:
            return 0;
        endif;
    }
}