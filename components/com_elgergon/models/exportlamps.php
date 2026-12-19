<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/models/datautils.php';
 
 /**
  * Export data materials for lamps projects.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
  class ElgergonModelExportLamps extends JModelDatabase
  { 
       
    function getState() {
        $state = parent::getState();
        $state -> set('data', ['exp' => $this-> getData($this -> getDb())]);
        return $state;
    }
        
    private function getData($db)
    {
        
	$query1 = "select ifNull(max(kefkod), 0) from haedf_elg_ergon_projectstates_jobdeals jd inner join haedf_elg_ergon_projects_projectsstates ps on jd.idProjectState = ps.id inner join haedf_elg_ergon_projects p on ps.idProject = p.id and p.idProjectType = 16";
	$lastKefCode = $db -> setQuery ($query1) -> loadResult();
	$query2 = "select 0 as HCOMID, d.id as HREC_ID, 0 as HRECSTATUS, 1 as HTrdFileType, ps.stateDate as TrdDate, 0 as DCOMID, dt.id as detailsID
        , 0 as rec_no, m.code as TrdItemCode, dt.quantity as TrdItemQuant
        , pds.discountPrice as TrdItemPrice, 0 as TrdItemDisc, m.unitPriceBuy as priceBuy, pds.discountPercent as TrdItempDisc 
        , 0 AS CCOMID, c.id as CREC_ID, 0 as RECSTATUS, c.id as cCode, c.firstName, c.surname
        , c.vatNo as cVatNo, c.address, c.zipCode as cZipCode1, mn.municipality as cArea1
        , c.telephone as cPhone1, '' as cPhone2, '' as cTelex,   ps.stateComments as cComment
        , c.email as cEmail, pf.profession as cProfession, 0 as cTaxKind,  c.taxOffice as cDOY, c.mobile as cMobile, c.exported, jd.id as idJobDeal, jd.discount
        from #__elg_ergon_projectstates_data_lamp_detail dt
        inner join #__elg_ergon_material m on dt.idNewLamp = m.id and dt.exported = 0
        inner join #__elg_ergon_projectstates_data_lamp d on d.id = dt.idProjectStateLamp
        inner join #__elg_ergon_projects_projectsstates ps on d.idProjectState = ps.id
        inner join #__elg_ergon_projects p on ps.idProject = p.id
        inner join #__elg_ergon_customers c on p.idCustomer = c.id
        inner join #__elg_geo_municipalities mn on mn.id = c.idMunicipality
        inner join #__elg_ergon_profession pf on c.idProfession = pf.id
        inner join #__elg_ergon_projects_projectsstates psj on ps.idProject = psj.idProject and psj.idProjectStep = 7 
        inner join #__elg_ergon_projectstates_jobdeals jd on psj.id = jd.idProjectState and ifNull(kefkod,0) = 0
        inner join #__elg_ergon_projectstates_proposals prop on prop.id = jd.idProposal
        inner join #__elg_deal_proposal_discount pds on pds.idProposal = prop.id and pds.idMaterial = m.id
        order by idJobDeal, HREC_ID, CREC_ID";
        $res =  $db -> setQuery($query2) -> loadAssocList();

	$lJ = '';
        $add = 1;
		if($lastKefCode == 0 || $lastKefCode < 120006):
			$lastKefCode = 120006;
		endif;
        for($i = count($res) - 1; $i >=0; $i--):
            if($lJ !== $res[$i]['idJobDeal']):
                $kefCode = $lastKefCode + $add;
				//echo $kefCode , ' ', $lastKefCode, ' ',$add;
                $add ++;
                $lJ = $res[$i]['idJobDeal'];                
            endif;
            $res[$i]['kefCode'] = $kefCode;
			$db -> setQuery("update #__elg_ergon_projectstates_jobdeals set kefKod =  $kefCode  where id = $lJ") -> execute();
        endfor;
        return $res;
    }
}
