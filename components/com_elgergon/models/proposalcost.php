<?php

    defined( '_JEXEC' ) or die( 'Restricted access' );
    jimport('joomla.filesystem.file');
    require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
    require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';
    require_once JPATH_COMPONENT_SITE .'/models/datautils.php';
 
 /**
  * Save proposal discount.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  */
 
 class ElgergonModelProposalCost extends JModelDatabase
 { 
    function getState() 
    {
        $data = $this -> getPData16 ($this ->getDb(), parent::getState() -> get('id'), 14 );
        $fileDir  = DataUtils::getDirectory2Save( 'files', $data[0]['idProject'] );
        $fileName = $this ->costFile( JPATH_SITE . '/media/com_elgergon/proposalstemplates/lampcost.odt', $data, $fileDir);
        $this -> storeDBRecord($data[0], $fileName, $data[3]);
        $state = new JRegistry();
        $state -> set('data', $data);
        return $state;
    }
    
    
    
    private function storeDBRecord($data, $fileName, $typeData)
    {
        $subData = [];
        $subData['idProjectState'] = $data['idProjectState'];
        $subData['idProject'] = $data['idProject'];
        $subData['proposalFile'] =  $fileName;
        $subData['proposalTitle'] =  $typeData['proposalType'];
        $subData['idProposalType'] = $typeData['idType'];
        $subData['idProposalCategory'] = $data['idProposalCategory'];
        require_once JPATH_COMPONENT_SITE . '/models/proposalsave.php';
        $state = new JRegistry();
        $state -> set('subData', $subData);
        $model = new ElgergonModelProposalSave();
        $model -> setState ( $state );
    }
    
    
    private function getPData16($db, $idProposal, $proposalTypeId)
    {
        $res = [];
        $res [] = $db -> setQuery ("select prp.proposal, ps.idProject, psp.id, idProposalCategory, ps.id as idProjectState, psp.discount
                from #__elg_ergon_projectstates_proposals psp
                inner join #__elg_ergon_proposal prp on psp.idProposalCategory = prp.id and psp.id = $idProposal
                inner join #__elg_ergon_projects_projectsstates ps on psp.idProjectState = ps.id") -> loadAssoc();
        
//        $res[]  =   $db -> setQuery("select m.code, m.material, dt.newWatt, m.unitPriceBuy, dt.quantity, m.unitpriceBuy * dt.quantity as materialTotal, d.idProjectState
//            from #__elg_ergon_projects_projectsstates p 
//            inner join #__elg_ergon_projectstates_data_lamp d on p.id = d.idProjectState and p.idProject = " . $res[0]['idProject'] . "
//            inner join #__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp
//            inner join #__elg_ergon_material m on dt.idNewLamp = m.id order by m.code") -> loadAssocList();        
        
        $res []  =   $db -> setQuery("select m.code, m.material, dt.newWatt, pd.discountPrice as unitPrice, sum(quantity )  as quantity
                    from #__elg_ergon_projects_projectsstates ps  
                    inner join #__elg_ergon_projectstates_data_lamp d on d.idProjectState = ps.id and ps.idProject = " . $res[0]['idProject'] 
                    . " inner join #__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp 
                    inner join #__elg_ergon_material m on dt.idNewLamp = m.id  
                    inner join #__elg_deal_proposal_discount pd on m.id = pd.idMaterial and idProposal = $idProposal
                    group by m.code, m.material, d.wattCost, dt.newWatt, pd.discountPrice") -> loadAssocList();
                
        $res [] =   $db -> setQuery("select concat(firstName, ' ', surname) as fullname , concat(mobile, ' ',  telephone) as telephone, p.id, c.address, c.email, u.name as salesman "
                . " from #__elg_ergon_customers c "
                . " inner join #__elg_ergon_projects p on c.id = p.idCustomer and p.id = " . $res[0]['idProject']
                . " inner join #__users u on p.idSalesMan = u.id") -> loadAssoc(); 
        
        $res[] = $db -> setQuery("select proposalType, idType from #__elg_ergon_proposaltype where id = $proposalTypeId") -> loadAssoc();
       
        return $res;        
    }
      
    private function costFile($template, $data, $fileDir)
    {
        $discPrc = $data[0]['discount'];
        $tbs = new clsTinyButStrong;
        $tbs -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
        $tbs -> LoadTemplate($template, OPENTBS_ALREADY_UTF8);
        $tbs -> MergeField('proposalfullname', $data[2]['fullname'] );
        $tbs -> MergeField('proposaltelephone', $data[2]['telephone'] );
        $tbs -> MergeField('proposalemail',  $data[2]['email'] );
        $tbs -> MergeField('proposaladdress',  $data[2]['address'] );
        $tbs -> MergeField('printdate',  date('m/d/Y') );
        $tbs -> MergeField('id',  $data[2]['id'] );
        for($i = 0;  $i < count($data[1]); $i++):
            $data[1][$i]['materialTotal'] = $data[1][$i]['unitPrice'] * $data[1][$i]['quantity']; 
        endfor;
        $tbs -> MergeBlock ('costs', $data[1]);    
        $totalCost = array_sum(array_column($data[1], 'materialTotal'));
        $tbs -> MergeField ('totalCost', $totalCost);
        $tbs -> MergeField('discountPrc', $discPrc );
        $discPrice = $totalCost *( 1 - ($discPrc / 100) );
        $tbs -> MergeField('discountTotal', number_format($discPrice, 2, ",", "." ) );
        $tbs -> MergeField('vatPrice', number_format($discPrice * 1.24, 2, ",", "." ));
        $fileName = $fileDir . '/costs_' . $data[0]['idProjectState'] . '.odt';
        
        $tbs -> Show( OPENTBS_FILE, $fileName);
        return $fileName;
    }
}