<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Model for making files.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelExportInstallments extends JModelDatabase
{ 
   
    private $fullTextCost;
    private $fatherName;
    private $zip;
    
    function getState() {
        $state = parent::getState();
      
        $this -> fullTextCost = $state -> get('fullTextCost');
        $this -> fatherName = $state -> get('fatherName');
        $this -> zip = $state -> get('zip');
        $state -> set('data', ['tmplData' => $this ->reformForInstallments($this -> getData( $this ->getDb(), $state -> get('idset')))]);
        return $state;
    }
    
    
    /**
     * Gets installments data from database
     * @param JDatabaseDriver $db 
     * @param INT $idDeals
     */
    protected function getData($db, $idSettlement)
    {
        return  $db -> setQuery("select si.total, si.expireDate, si.`idSettlement`, c.firstname, c.surname, ps.stateDate,c.address, 
            c.city, m.municipality, c.IDNo, c.vatNo, c.fatherName, c.zipCode
                from #__elg_deal_settlement_installment si
                inner join #__elg_deal_settlement s on s.id = si.idSettlement and s.id = $idSettlement
                inner join #__elg_ergon_projectstates_jobdeals j on s.idDeal = j.id
                inner join #__elg_ergon_projects_projectsstates ps on ps.id = j.idProjectState
                inner join #__elg_ergon_projects p on ps.idProject = p.id
                inner join #__elg_ergon_customers c on c.id = p.idCustomer
                inner join #__elg_geo_municipalities m on m.id = c.idMunicipality" ) -> loadAssocList(); 
    }
    
    private function reformForInstallments($data)
    {
        return array_map(array($this, 'textDates'), $data);
    }
    
    private function textDates($row)
    {   
        $months = ['Ιανουαρίου', 'Φεβρουαρίου', 'Μαρτίου', 'Απριλίου', 'Μαϊου', 'Ιουνίου', 'Ιουλίου', 'Αυγούστου', 'Σεπτεμβρίου', 'Οκτωβρίου', 'Νοεμβρίου', 'Δεκεμβρίου'];
        setlocale(LC_ALL, 'el_GR.UTF8');
        $tExpire = strtotime($row['expireDate']);
        $tState = strtotime($row['stateDate']);
        $row['expireDate'] =  date ('d', $tExpire) . ' ' . $months[date('m', $tExpire) - 1] . ' ' . date('Y', $tExpire); 
        $row['stateDateFull'] = date ('d', $tState) . ' ' . $months[date('m', $tState) - 1 ] . ' ' . date('Y', $tState);
        $row['stateDate'] = date('d/m/Y', $tState);
       
        $row['fullTextCost'] = $this -> fullTextCost;
        $row['fullName'] = $row['firstname'] . ' ' . $row['surname'];
        return $row;
    }
}