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



class ElgergonModelStatsTziros extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = array();
        $form = array();
        
        $idProjectType = $state->get('idProjectType', '');
        $year = $state->get('year', date('Y')) ;
        $form['stats'] = JForm::getInstance('statstziros', Utils::getDefaultFormPath() .'/statstziros.xml');
        $form['stats']->setValue('idProjectType', null, $idProjectType);
        $form['stats']->setValue('year', null, $year);
     
       
        $db = $this->getDb();
        
        $query = 'select  f.stateMonth, pt.projectType, sum(ifNull(jd.cost, 0)) as cost, sum(ifNull(jd.costVat,0)) as costVat
                ,sum(ifNull(jd.insuranceCost, 0)) as insuranceCost,  sum(ifNull(jd.commission, 0)) as commission
                ,sum(a.materialCost), sum(b.personelAmount), pt.id as idProjecetType, count(*) as population
                from haedf_elg_ergon_projectstates_jobdeals jd 
                inner join haedf_elg_ergon_projects p on jd.idProject = p.id
                inner join haedf_elg_ergon_projecttypes pt on p.idProjectType = pt.id
                    /** material **/
                    left join (
                        select  sum(imm.cost) as materialCost, im.idProject
                        from haedf_elg_ergon_projectstates_implementation im 
                        inner join haedf_elg_ergon_projectstates_implementation_material imm on im.id = imm.idImplementation 
                        group by im.idProject)  a on a.idProject = jd.idProject 
                    /** salaries **/
                    left join (
                    select sum(psl.amount + (psl.dayFraction * psl.insurance) ) as personelAmount, psl.idProject 
                    from  haedf_elg_ergon_personnel_salaries psl 
                    group by psl.idProject
                    ) b on b.idProject = jd.idProject
                    /**   step **/
                    inner join (
                        select distinct idProject, month(ps.stateDate) as stateMonth from haedf_elg_ergon_projects_projectsstates ps 
                        inner join haedf_elg_ergon_projects p on ps.idProject = p.id
                        where ps.idProjectStep = 90  and year(ps.stateDate)= \'' . $year . '\' ' . ( $idProjectType != '' ? '  and p.idProjectType = ' . $idProjectType : '') .
                   ' ) f on f.idProject = jd.idProject
                    
                    where jd.isNotSuccess = 0
                    group by pt.projectType, idProjectType,  stateMonth 
                    order by stateMonth, projectType ';

   
        $db->setQuery($query);
        $data['stats'] = $db->loadRowList();
        $state->set('data', $data);
        $state->set('forms', $form);
        return $state;
    }
}