<?php
/*------------------------------------------------------------------------
# com_elgergon: e-logism's project managment.
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
use Joomla\CMS\Factory;
class ElgergonModelProjects extends JModelDatabase{
    public function getState() {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $dataUtils = new DataUtils();
        $filters = $dataUtils -> getFiltersData();
        $whereV = '';        
        $and = '';
        $user = Factory::getUser();
        $authorisedProjectTypesIds = $dataUtils -> getSalesManProjectTypes( $user  );
        $minDateField = $dataUtils -> getUserField($user, 2 );
        if ( $minDateField != null) {
            $minDate = $minDateField -> rawvalue;
        }
        else {
            $minDate = '';
        }

        $query  ->select("p.id, pst.projectStep, psd.stateDate, pt.projectType, concat(c.surname, ' ', c.firstname) as fullname, mn.municipality, ps.projectState, c.id as idCustomer, fp.financialProgram, fps.financialProgramState, c.telephone, c.mobile, stepState, psd.idProjectStep, psd.idProjectStepState, u.name, psd.stateComments ")
                ->from('#__elg_ergon_projects_projectsstates psd')
                ->innerJoin('#__elg_ergon_projects p on psd.idProject = p.id')
                ->innerJoin('#__elg_ergon_customers c on p.idCustomer = c.id');
                //->innerJoin('#__elg_ergon_projecttypes pt on p.idProjectType = pt.id' . (DataUtils::isSalesMan() === true ? ' and (p.idSalesMan =  ' . JFactory::getUser() -> id . ')' : '')  )
        $query->leftJoin('#__elg_geo_municipalities mn on p.idMunicipalityProject = mn.id')
                ->innerJoin('#__elg_ergon_projectstates ps on psd.idProjectState = ps.id')
                ->innerJoin('#__elg_ergon_projectsteps pst on psd.idProjectStep = pst.id')
                ->innerJoin('#__elg_ergon_stepstates stst on stst.id = psd.idProjectStepState')
                ->leftJoin('#__elg_ergon_financialsprograms fp on p.idFinancialProgram = fp.id')
                ->leftJoin('#__elg_ergon_financialprogramstate fps on fps.id =  psd.idFinancialProgramState')
                ->leftJoin('#__users u on p.idSalesMan = u.id ');
        $onTypeClause= '';
        
        
        if ( count($authorisedProjectTypesIds) > 0 ) {
            $whereV .= $and . " p.idProjectType in (" . implode ( ",", $authorisedProjectTypesIds ) . ") ";
            $and = " and ";
        }
        elseif ( $dataUtils -> isEshopUser( $user ) ) 
        {
            $onTypeClause= ' and pt.id = 10 ';
        }
        elseif( DataUtils::isSalesManSuperVisor() )
        {
            $onTypeClause= '   and ( p.idProjectType =  18 ) ' ;
        }
        elseif( DataUtils::isSalesMan() )
        {
            $onTypeClause= '   and (p.idSalesMan =  ' . $user -> id . ') ' ;
        }
        
        $query -> innerJoin('#__elg_ergon_projecttypes pt on p.idProjectType = pt.id ' . $onTypeClause );
     
        if ( $minDate != "" && ( $filters->currentDateFrom == '' ||  $filters -> currentDateFrom < $minDate ) ) {

            $whereV .=   $and . ' stateDate >= ' . $db->quote($minDate . ' 00:00:00');
            $and = ' and ';
            $filters -> currentDateFrom = $minDate;
        }
        elseif($filters->currentDateFrom != '' && $filters->idProjectState != "14")
        {
            $whereV .=   $and . ' stateDate >= ' . $db->quote($filters->currentDateFrom . ' 00:00:00');
            $and = ' and ';
        }
        
        if($filters->currentDateTo != '' && $filters->idProjectState != "14")
        {
            $whereV .= $and . '  stateDate <= ' . $db->quote($filters->currentDateTo . ' 23:59:59');
            $and = ' and ';
        }
        
        if($filters->idProjectStep >0 )
        {
            $whereV .= $and . '  idProjectStep = '  . $filters->idProjectStep;
            $and = ' and ';
            //$whereV = $where2;
        }
        else 
        {
//            $whereV  = ' psd.id in (select max(id) from #__elg_ergon_projects_projectsstates 
//                    ' . ($where2 != ''? ' where ' . $where2 : '') . ' group by idProject)';
            $query->innerJoin('(select max(id) as id from #__elg_ergon_projects_projectsstates group by idProject) ins on psd.id = ins.id');
        }
        
        if($filters->idProjectState == "14")
        {
           $laborYear = $filters->laborYear;
           if($laborYear == 0)
           {
               $laborYear = date("Y");
               $filters->laborYear = $laborYear;
           }
//           $whereV .= $and ." psd.idProject in( select pc.idProject
//                        from haedf_elg_ergon_projectstates_contract pc
//                        inner join haedf_elg_ergon_projectstates_contract_labordate pcl on pc.id = pcl.idContract
//                        where '$laborYear'  = year(supportLaborDate) )";
           $query->innerJoin(" (select pc.idProject from #__elg_ergon_projectstates_contract pc inner join #__elg_ergon_projectstates_contract_labordate pcl on pc.id = pcl.idContract where year(supportLabordate) = $laborYear ) inpc on psd.idProject = inpc.idProject");
           //$and = ' and ';
           
           }
        elseif($filters->idProjectState == "17")
        {
            $query->innerJoin(" (
                        select jd.idProject 
                        from #__elg_ergon_projectstates_jobdeals jd 
                        left join 
                        (select idProject, sum(amount) as amount from #__elg_ergon_projectstates_jobdeals_payments group by idProject) as jdp on jd.idProject = jdp.idProject 
                        inner join (select idProject from #__elg_ergon_projects_projectsstates where idProjectStep >= 90) as inaf on jd.idProject = inaf.idProject
                        group by jd.idProject,jdp.amount
                        having ifNull(sum(jd.cost + costvat + insuranceCost)  - ifNull(jdp.amount,0), 0) > 0 
                        ) as inam on inam.idProject = psd.idProject");
        }
        elseif($filters->idProjectState == "13")
        {
            $whereV .=  $and . '  idProjectState in(13,14) ';
            $and = ' and ';
        }
        elseif($filters->idProjectState == "16")
        {

            $query->innerJoin(" (
                                    select id from haedf_elg_ergon_projectsteps inpst
                                    inner join
                                    ( 
                                        select min(stepCode) as stepCode  from haedf_elg_ergon_projectsteps
                                        where idProjectType is not null
                                        group by idProjectType
                                    ) as inmaxpst on inpst.stepCode = inmaxpst.stepCode 
                                ) as inps on idProjectStep = inps.id
                                and idProjectStepState = 1  ");
            
        }
        elseif($filters->idProjectState == -1)
        {
            $whereV .= $and . ' (psd.idProjectStep < 7 or psd.idProjectStep = 47)  ';
            $and = ' and ';
        }
        elseif($filters->idProjectState != 0)
        {
            $whereV .= $and . ' and psd.idProjectStepState = ' . $filters->idProjectState;
            $and = ' and ';
        }
        
        
        
        
        if($filters->idProject >0) {
            $whereV .=  $and . ' psd.idProject = ' . $filters->idProject ;
            $and = ' and ';
        }

        if($filters->idCustomer > 0 )
        {
            $whereV .=  $and . '  c.id = ' . $filters->idCustomer;
            $and = ' and ';            
        }
        if($filters->telephone != '') 
        {
            $whereV .= $and .  '  ( c.telephone  like' . $db->quote('%' . $db->escape( $filters->telephone ) . '%' ) . ' or  c.mobile like' . $db->quote('%' . $db->escape( $filters->telephone ) . '%' ) . ') '; 
            $and = ' and ';           
        }
        
        if($filters->idCustomerMunicipality != '') 
        {
            $whereV .=  $and  . '  c.idMunicipality = ' . $filters->idCustomerMunicipality;
            $and = ' and ';
           
        }
        if($filters->idProjectMunicipality != '') 
        {
            $whereV .= $and . ' p.idMunicipalityProject = ' . $filters->idProjectMunicipality; 
            $and = ' and ';
        }
        
        if($filters->idProjectType > 0 )
        {
            $whereV .= $and . ' pt.id = ' . $filters->idProjectType;
            $and = ' and ';
        }
        
        if($filters->idProjectStepState > -1 )
        {
            if($filters->idProjectStepState == "0")
            {
                $whereV .= $and . ' psd.idProjectStepState in (1,2) ';
                $and = ' and ';
            }
            else 
            {
                if($filters->idProjectStepState != "")
                {
                    $whereV .= $and . ' psd.idProjectStepState = ' . $filters->idProjectStepState;
                    $and = ' and ';
                }
            }
            
        if($filters -> idUserCreated > 0 )
        {
            $whereV .= $and . ' p.idUserCreated = ' . $filters -> idUserCreated;
            $and = ' and ';
        }
        }
        
        
        
        if($filters->idFinancialProgram != 0 )
        {
            $vals = explode("-", $filters->idFinancialProgram);
            $whereV .= $and . ' p.idFinancialProgram = ' . $vals[0];
            $and = ' and ';
            if($vals[1] > 0)
            {
                $whereV .= $and . ' psd.idFinancialProgramState = ' . $vals[1];
                $and = ' and ';
            }
        }
        
        if($filters->idProject >0) {
            $whereV .= $and . ' psd.idProject = ' . $filters->idProject ;
            $and = ' and ';
        }
        
         if(is_numeric($filters->delay)) {
            $whereV .= $and . ' datediff(now(), psd.stateDate) >= ' . $filters->delay ;
            $and = ' and ';
            if ($filters->idProjectStepState == "")
            {
                $whereV .= $and . ' psd.idProjectStepState in (1,2, 5, 6) ';
                $and = ' and ';
            }
        }
        
        
        If ( $whereV != '' )
        {
            $query->where($whereV);
        }
        $orderPar = $state->get('order','');
        if($orderPar == ''):
            $query->order('stateDate desc');
        else:
            $query->order($orderPar);
        endif;
        
        $db->setQuery($query);
//       echo $query;
//        exit;
        $form['filters'] = JForm::getInstance('projectsfilters', Utils::getDefaultFormPath() .'/filters.xml');
        $form['filters']->setValue('telephone', null, $filters -> telephone);
        $form['filters']->setValue('idProjectType', null, $filters -> idProjectType);
        $form['filters']->setValue('idProjectStep', null, $filters -> idProjectStep);
        $form['filters']->setValue('idProjectStepState', null, $filters -> idProjectStepState);
        $form['filters']->setValue('idProjectType', null, $filters -> idProjectType);
        $form['filters']->setValue('idFinancialProgram', null, $filters -> idFinancialProgram);
        $form['filters']->setValue('idProjectState', null, $filters -> idProjectState);
        $form['filters']->setValue('laborYear', null, $filters -> laborYear);
        $form['filters']->setValue('delay', null, $filters ->delay);
        $state->set('forms', $form);
        $state->set('data', $db->loadObjectList());
        $state->set('kefkods', DataUtils::getProjectKefKod($db));
        return $state;
    }
}
