<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require 'datautils.php';
 /**
  * Proposals model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */



class ElgergonModelProjectsSummary extends JModelDatabase{ 
    function getState() 
    {
        $state = parent::getState();
        $idProjectType = $state -> get('idProjectType', 0);
        $dateFrom = $state -> get('dateFrom', '');
        $dateTo = $state -> get('dateTo', '');
        if($dateFrom !== '')
        {
            $dF = date_parse_from_format('d/m/Y', $dateFrom);
            $dateFrom = $dF['year'] . '-' . $dF['month'] . '-' . $dF['day'];
        }
        else 
        {
            $dateFrom = date('Y') . '-1-1';
        }
        if($dateTo !== '')
        {
            $dT = date_parse_from_format('d/m/Y', $dateTo);
            $dateTo = $dT['year'] . '-' . $dT['month'] . '-' . $dT['day'];
        }
        
        $forms['summary'] = JForm::getInstance('projectsummary', Utils::getDefaultFormPath() .'/projectsummary.xml');
     
        $forms['summary'] -> setValue('dateFrom', null, $dateFrom);
        $forms['summary'] -> setValue('dateTo', null, $dateTo);
        $andVal = '';
        $where = '';
        $query = 'select p.idProjectType, pt.projectType, count(p.id) as totals, count(toCom.id) as toCom, count(tech.id) as tech, count(comPres.id) as comPres, count(pres.id) as pres, count(pendingDeal.id) as pendingDeal,  count(succeded.id) as succeded, count(failed.id) as failed
            from haedf_elg_ergon_projects p
            inner join haedf_elg_ergon_projecttypes pt on p.idProjectType = pt.id 
            left join  haedf_elg_ergon_projects_projectsstates  toCom on toCom.idProject = p.id and toCom.idProjectStep = 1 and toCom.idProjectStepState = 1 '  
            . ' left join  haedf_elg_ergon_projects_projectsstates  tech on tech.idProject = p.id and tech.idProjectStep = 2 and tech.idProjectStepState = 1 '
            . ' left join  haedf_elg_ergon_projects_projectsstates  comPres on comPres.idProject = p.id and comPres.idProjectStep = 4 and comPres.idProjectStepState = 1 '
            . ' left join  haedf_elg_ergon_projects_projectsstates  pres on pres.idProject = p.id and pres.idProjectStep = 5 and pres.idProjectStepState = 1 ' 
            . ' left join  haedf_elg_ergon_projects_projectsstates  pendingDeal on pendingDeal.idProject = p.id and pendingDeal.idProjectStep = 7 and pendingDeal.idProjectStepState = 1 ' 
            . ' left join  haedf_elg_ergon_projects_projectsstates  succeded on succeded.idProject = p.id and succeded.idProjectStep = 7 and succeded.idProjectStepState = 3 '
            . ' left join  haedf_elg_ergon_projects_projectsstates  failed on failed.idProject = p.id and failed.idProjectStep = 7 and failed.idProjectStepState = 5  '; 
            if ($dateFrom != ''):
                $where .= " (toCom.stateDate >= '$dateFrom' or tech.stateDate >= '$dateFrom'  or comPres.stateDate >= '$dateFrom'  or pres.stateDate >= '$dateFrom' or pendingDeal.stateDate >= '$dateFrom' or succeded.stateDate >= '$dateFrom' or failed.stateDate >= '$dateFrom') ";
                $andVal = " and ";
            endif;
            if ($dateTo != ''):
                $where .= " $andVal (toCom.stateDate <= '$dateTo' or tech.stateDate <= '$dateTo' or comPres.stateDate <= '$dateTo' or pres.stateDate <= '$dateTo' or pendingDeal.stateDate <= '$dateTo' or succeded.stateDate <= '$dateTo' or failed.stateDate <= '$dateTo') ";
            endif;
            $query .= ($where != '' ? "where $where" : '') . ' group by p.idProjectType, pt.projectType';
        $data = ['pSum' => $this -> getDb() -> setQuery( $query ) -> loadAssocList()];
        $state -> set('data', $data);
        $state -> set('forms', $forms);
        return $state;
    }
}