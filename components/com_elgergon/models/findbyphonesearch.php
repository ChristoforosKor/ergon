<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
    require JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Customers model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


defined( '_JEXEC' ) or die( 'Restricted access' );
class ElgergonModelFindByPhoneSearch extends ModelSave{ 
    function getState() {
         $state = parent::getState();
        $filters = DataUtils::getFiltersData();
        
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query->select("c.id, psd.idProject as idProject, c.firstname, c.surname, concat(c.surname, ' ', c.firstname) as fullname, cn.county, municipality, c.telephone, c.mobile, c.email")
                ->from('#__elg_ergon_projects_projectsstates psd')
                ->innerJoin('#__elg_ergon_projects p on psd.idProject = p.id')
                ->innerJoin('#__elg_ergon_customers c on p.idCustomer = c.id')
                ->innerJoin('#__elg_geo_counties cn on c.idCounty = cn.id')               
                
                
                ->innerJoin('#__elg_ergon_projecttypes pt on p.idProjectType = pt.id')
                ->leftJoin('#__elg_geo_municipalities mn on p.idMunicipalityProject = mn.id')
                ->innerJoin('#__elg_ergon_projectstates ps on psd.idProjectState = ps.id')
                ->innerJoin('#__elg_ergon_projectsteps pst on psd.idProjectStep = pst.id');
                // ->where("mobile  like " . $db->quote ('%' . $db->escape( $telephone ) . '%') . " or telephone  like " . $db->quote('%' . $db->escape( $telephone ) .  '%'))
                // ->order('fullname');
       
        $and = '';
        $where2 = '';    
        if($filters->currentDateFrom != '')
        {
            $where2 .=   $and . ' stateDate >= ' . $db->quote($filters->currentDateFrom . ' 00:00:00');
            $and = ' and ';
        }
        
        if($filters->currentDateTo != '')
        {
            $where2 .= $and . '  stateDate <= ' . $db->quote($filters->currentDateTo . ' 23:59:59');
            $and = ' and ';
        }
        
        if($filters->idProjectStep >0 )
        {
            $where2 .= $and . '  idProjectStep = '  . $filters->idProjectStep;
            $and = ' and ';
        }
        
        
        $whereV  =''; // 'psd.id in (select max(id) from #__elg_ergon_projects_projectsstates 
                    //' . ($where2 != ''? ' where ' . $where2 : '') . ' group by idProject)';
        
        
        
        
        if($filters->idProject >0) {
            $whereV .= ' and psd.idProject = ' . $filters->idProject ;
        }

        
        if($filters->idCustomer > 0 )
        {
            $whereV .= '  and  c.id = ' . $filters->idCustomer;
            
        }
        if($filters->telephone != '') 
        {
            $whereV .= '  and  ( c.telephone  like' . $db->quote('%' . $db->escape( $filters->telephone ) . '%' ) . ' or  c.mobile like' . $db->quote('%' . $db->escape( $filters->telephone ) . '%' ) . ') '; 
           
        }
        
        if($filters->idCustomerMunicipality != '') 
        {
            $whereV .= '  and   c.idMunicipality = ' . $filters->idCustomerMunicipality; 
           
        }
        if($filters->idProjectMunicipality != '') 
        {
            $whereV .= '  and   p.idMunicipalityProject = ' . $filters->idProjectMunicipality; 
           
        }
        
        if($filters->idProjectType > 0 )
        {
            $whereV .= ' and  pt.id = ' . $filters->idProjectType;
            
        }
        if($whereV != '')
        {
        
          $whereV  = 'psd.id in (select max(id) from #__elg_ergon_projects_projectsstates 
                    ' . ($where2 != ''? ' where ' . $where2 : '') . ' group by idProject)' . $whereV;
            $dbg = $whereV;
            $query->where($whereV);
            $query->order('fullname');
            
            $db->setQuery($query);
            $data = $db->loadObjectList();
        }
        else 
        {
            $data = array();
        }
            $forms = array();
            $forms['filters'] = JForm::getInstance('findbyphone', Utils::getDefaultFormPath() .'/filters.xml');
        
            $state->set('forms',$forms);
            $state->set('data', $data);
        return parent::getState();
        return $state;
    }
}
?>