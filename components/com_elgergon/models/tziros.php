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



class ElgergonModelTziros extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = array();
        $form = array();
        $idProjectType = $state->get('idProjectType', '');
        $dateFrom = $state->get('dateFrom', '') ;
        $dateTo = $state->get('dateTo', '');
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
        $form['tziros'] = JForm::getInstance('tziros', Utils::getDefaultFormPath() .'/tziros.xml');
        $form['tziros']->setValue('idProjectType', null, $idProjectType);
        $form['tziros']->setValue('dateFrom', null, $dateFrom);
        $form['tziros']->setValue('dateTo', null, $dateTo);
       
        $db = $this->getDb();
		
        $query = 'select  c.firstname, c.surname, sum(ifNull(jd.cost, 0)) as cost, sum(ifNull(jd.costVat,0)) as costVat,  sum(ifNull(jd.insuranceCost, 0)) as insuranceCost, pt.projectType, sum(ifNull(jd.commission, 0)) as commission, jd.idProject, a.materialCost, b.personelAmount
                    from haedf_elg_ergon_projectstates_jobdeals jd 
                    inner join #__elg_ergon_projects p on jd.idProject = p.id
                    inner join #__elg_ergon_customers c on p.idCustomer = c.id
                    inner join #__elg_ergon_projecttypes pt on p.idProjectType = pt.id
                    left join (
                        select  sum(imm.cost) as materialCost, im.idProject
                    from haedf_elg_ergon_projectstates_implementation im 
                    inner join haedf_elg_ergon_projectstates_implementation_material imm on im.id = imm.idImplementation 
                    group by im.idProject)  a on a.idProject = jd.idProject 
                    left join (
                    select sum(psl.amount + (psl.dayFraction * psl.insurance) ) as personelAmount, psl.idProject 
                    from  haedf_elg_ergon_personnel_salaries psl 
                    group by psl.idProject
                    ) b on b.idProject = jd.idProject
                    inner join (
                    select distinct idProject from haedf_elg_ergon_projects_projectsstates ps 
                    inner join haedf_elg_ergon_projects p on ps.idProject = p.id
                    where ps.idProjectStep = 90 ' . ($dateFrom !== '' ? ' and ps.stateDate >= ' . $db->quote($dateFrom) : '' ) . ($dateTo !== '' ? ' and ps.stateDate <= ' . $db->quote($dateTo) : '' ) . ($idProjectType > 0 ? ' and p.idProjectType = ' . $idProjectType : '') . '
                    ) f on f.idProject = jd.idProject
                    
                    where jd.isNotSuccess = 0
                    group by c.firstname, c.surname, idProject, materialCost, personelAmount, pt.projectType
                    order by idProject, projectType, surname, firstname';
		//echo $query;
        $db->setQuery($query);
        $data['tziros'] = $db->loadAssocList();
        $state->set('data', $data);
        $state->set('forms', $form);
        return $state;
    }
}