<?php

/**
 * e-logism's ergon make files
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/models/makefiles.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';
 /**
  * Model for making files.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelMakeFilesPT16 extends ElgergonModelMakeFiles
 { 
    
    function setState(JRegistry $state) {
        $idProjectsState = $state -> get('id');
        $filesData = $this ->store2DB($state);
        if($filesData !== []):
            $agreementFile = '';
            $contractFile = '';
            foreach($filesData as $item):
                if ($item['idFileType'] == DataUtils::$FILE_TYPE_PRIVATE_AGREEMENT):
                    $agreementFile = JPATH_SITE . '/' . $item['filePath'];
                elseif ($item['idFileType'] == DataUtils::$FILE_TYPE_RENT_MOBILE):
                    $contractFile = JPATH_SITE . '/' . $item['filePath'];
                endif;
            endforeach;
            unset($item);
            $dir = dirname($contractFile);
            if (!file_exists($dir)):
                mkdir($dir);
            endif;
            $this -> storeFiles($this -> getData($this ->getDb(), $idProjectsState), $contractFile, $agreementFile);
        endif;
    }
    
    
    /**
     * This method added for lamp porject to be used in the future as strategy method
     * @param JDatabaseDriver $db 
     * @param INT $idProject 
     * @return ARRAY
     */
    protected function getData($db, $idProjectsState)
    {
        $res = [];
        $res['project'] =  $db -> setQuery("select p.id, p.idProjectType, p.projectAddress, c.firstName, c.surname, concat(c.firstName, ' ', c.surname) as fullName, c.discreteTitle, ps.stateDate, c.telephone, 
            c.mobile, c.email, mn.municipality, c.address, c.vatNo, c.taxOffice, projectAddress, mp.municipality as projectMunicipality, p.id, c.fatherName, c.IDNo, c.authorityOfID
            from #__elg_ergon_projects p
            inner join #__elg_ergon_customers c on p.idCustomer = c.id
            inner join #__elg_ergon_projects_projectsstates ps on ps.idProject = p.id and ps.id = $idProjectsState and ps.idProjectStep = 7
            inner join #__elg_geo_municipalities mn on c.idMunicipality = mn.id
            inner join #__elg_geo_municipalities mp on p.idMunicipalityProject = mp.id " ) -> loadAssoc(); 
        $res['installments'] = $db -> setQuery("select si.idSettlement, si.total, si.expireDate
            from #__elg_deal_settlement_installment si
            inner join #__elg_deal_settlement s on s.id = si.idSettlement
            inner join #__elg_ergon_projectstates_jobdeals jd on jd.id = s.idDeal
            inner join #__elg_ergon_projects_projectsstates ps on ps.id = jd.idProjectState and ps.idProject = " . $res['project']['id'] . "
            order by idSettlement, expireDate") -> loadAssocList();
        $res['proposal'] = $db -> setQuery("select proposalFile from #__elg_ergon_projectstates_proposals where idProjectState = $idProjectsState and idProposalType = 1") -> loadAssoc();
        return $res;
    }
    
    
    private function storeFiles($data, $contractFile, $agreementFile)
    {
        
        $no = count($data['installments']);
        if ($no > 0):
            $data['project']['no'] = $no;
            $data['project']['endDate'] = $data['installments'][$no -1]['expireDate'];
            $data['project']['installment'] = $data['installments'][0]['total'];
        else:
            $data['project']['no'] = 0;
            $data['project']['endDate'] = '';
            $data['project']['installment'] = 0;
        endif;
        setlocale(LC_TIME, 'el_GR');
        $data['project']['stateDateDay'] = strftime('%A', strtotime($data['project']['stateDate']));
        $data['project']['stateDate'] = date( 'd/m/Y', strtotime($data['project']['stateDate']));
        $data['project']['endDate'] = date( 'd/m/Y', strtotime($data['project']['endDate']));
        $data['project']['proposalNo'] = baseName($data['proposal']['proposalFile']);
        $totalI = array_sum( array_column( $data['installments'],'total' ) );
        $tbs = new clsTinyButStrong;        
        $tbs -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
        $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/lamp_private_agreement.odt', OPENTBS_ALREADY_UTF8);
        $tbs -> MergeField('a', $data['project']);
        $tbs -> Show(OPENTBS_FILE, $agreementFile);
        
        $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/contract_rent_mobile.odt', OPENTBS_ALREADY_UTF8);
        $tbs -> MergeField('a', $data['project']);
        $tbs -> MergeBlock('c', $data['installments']);
        $tbs -> MergeField('total', $totalI);
        $tbs -> Show(OPENTBS_FILE, $contractFile);        
       
        
      
    }
    
    private function store2DB($state)
    {
        $idProjectType = $state -> get('idProjectType');
        if (file_exists(JPATH_COMPONENT_SITE . "/models/dbfilespt$idProjectType.php")):
            include_once JPATH_COMPONENT_SITE . "/models/dbfilespt$idProjectType.php";
            $mClass =  "ElgergonModelDBFilesPT$idProjectType";
            $m = new $mClass();
            $m -> setState($state);
            return $m -> getState() -> get('data')['files'];
        else:
            return ['files' => []];
        endif;
    }
}