<?php

    defined( '_JEXEC' ) or die( 'Restricted access' );
    jimport('joomla.filesystem.file');
    require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
    require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';
    require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_aggregate.php';
    require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Save proposal discount.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  */
 
 class ElgergonModelProposalDiscountSave extends JModelDatabase
 { 
    function setState(JRegistry $state) 
    {
        $subData =  $state -> get('subData');
        $table = JTable::getInstance('proposaldiscount');
        $table -> idProposal = $subData['idProposal'];
        foreach($subData['discountPrice'] as $idMaterial => $discountPrice):            
            $table -> idMaterial = $idMaterial;
            $table -> discountPercent = $subData['itemDiscount'][$idMaterial];
            $table -> discountPrice = $discountPrice;
            $table -> insertWithUniqueKey();
        endforeach;
        unset($idMaterial);
        unset($discountPrice);
		$subData['idProposalCategory'] = 166;  // bug to fix so as not to have these values hard coded
        $fileDir  = DataUtils::getDirectory2Save( 'files', $subData['idProject'] );
		//echo $subData['idProposalCategory'], ' - ' ,  $subData['idProposal'];
		
        $projectData= $this -> getPData16($this ->getDb(), $subData['idProject'], $subData['idProposal'], $subData['idProposalCategory']);
		$projectData[2]['proposal'] = '40.Τοποθέτηση Λαμπτήρων';
		$projectData[2]['typeCode'] = '110';
		$projectData[2]['proposalCode'] = '10'; // bug to fix so as not to have these values hard coded
        $fileName = $this -> makeProposal($projectData, $subData, $fileDir);
        $tbProp = JTable::getInstance('proposal');
        $tbProp -> load($table -> idProposal);
        $tbProp -> proposalFile = str_replace(JPATH_SITE, '', $fileName);
		
        $tbProp -> proposalTitle = $projectData[2]['proposal'] . '_' . $projectData[2]['typeCode'] . '_' . $projectData[2]['proposalCode'];
        $tbProp -> store();
    }
    
    
    
    private function getPData16($db, $idProject, $idProposal, $idProposalCategory)
    {
        $res = [];
        $res[]  =   $db -> setQuery("select dt.areaSection, oldLamp, m.code, hourPerDay, dayPerYear, oldWatt, newWatt, lampBase, quantity, d.wattCost, (hourPerDay * dayPerYear * quantity) as hoursQuantity  
            from #__elg_ergon_projects_projectsstates p 
            inner join #__elg_ergon_projectstates_data_lamp d on p.id = d.idProjectState and p.idProject = $idProject
            inner join #__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp
            inner join #__elg_ergon_material m on dt.idNewLamp = m.id order by dt.areaSection") -> loadAssocList();
        
        $res []  =   $db -> setQuery("select m.code, m.material, dt.newWatt, pd.discountPrice as unitPrice, sum(quantity )  as quantity
                    from #__elg_ergon_projects_projectsstates ps  
                    inner join #__elg_ergon_projectstates_data_lamp d on d.idProjectState = ps.id and ps.idProject = $idProject
                    inner join #__elg_ergon_projectstates_data_lamp_detail dt on d.id = dt.idProjectStateLamp 
                    inner join #__elg_ergon_material m on dt.idNewLamp = m.id  
                    inner join #__elg_deal_proposal_discount pd on m.id = pd.idMaterial and idProposal = $idProposal
                    group by m.code, m.material, d.wattCost, dt.newWatt, pd.discountPrice") -> loadAssocList();
        
        $res [] =   $db ->setQuery("select pt.proposalCode as typeCode, p.proposalCode, p.idProposalType, p.proposal "
                . " from #__elg_ergon_proposal p "
                . " inner join #__elg_ergon_proposaltype pt on p.idProposalType = pt.id and p.id = $idProposalCategory") -> loadAssoc();
                
        $res [] =   $db -> setQuery("select firstName, surname , concat(mobile, ' ',  telephone) as telephone, p.id, c.address, c.email, u.name as salesman "
                . " from #__elg_ergon_customers c "
                . " inner join #__elg_ergon_projects p on c.id = p.idCustomer and p.id = " . $idProject
                . " left join #__users u on p.idSalesMan = u.id") -> loadAssoc();
       
        return $res;        
    }
    
    private function makeProposal($data, $subData,   $fileDir)
    {
        
        $proposalCode = $data[2]['typeCode'] . "." . $data[2]['proposalCode'];
		$proposalCode = '100.10';
        $code = CommonUtils::getNumWithZeros($data[3]['id'], 6);
        $dn = date('Y-m-d');
        $cd = CommonUtils::getDateFormated($dn, 'dmY');
        $proposalfullname= $data[3]['surname'] . ' ' . $data[3]['firstName'];
        $proposaltelephone= $data[3]['telephone'];
        $proposaldate =  CommonUtils::getDateFormated($dn);
        $codePart= '.' . $cd . '.' . $code;

        $tbs = new clsTinyButStrong;
        $tbs -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
        $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/' .$proposalCode . '.odt', OPENTBS_ALREADY_UTF8);
        $tbs -> MergeField('proposalfullname', $proposalfullname );
        $tbs -> MergeField('proposaltelephone', $proposaltelephone );
        $tbs -> MergeField('proposalemail',  $data[3]['email'] );
        $tbs -> MergeField('proposaladdress',  $data[3]['address'] );
        $tbs -> MergeField('proposaldate', $proposaldate );
        $tbs -> MergeField('proposalcode', $codePart );
        $tbs -> MergeField('lightAdvice', ($data[3]['salesman'] !== '' ? $data[3]['salesman'] : 'Κωνσταντίνος Μωραΐτης') );
        $method = 'mergeData' . $data[2]['idProposalType'];
        $fileCode = $proposalCode . '.' . $cd . '.' . $code . '.odt';
        $fileName = $fileDir . '/' . $fileCode; 
        if(method_exists($this, $method)): //////////////////////////////////// select method based on proposal type
            $this -> $method($data, $subData, $tbs, $proposalCode, $fileCode);
        endif;
        
        $tbs -> Show( OPENTBS_FILE, $fileName);
        return str_replace(JPATH_SITE, '', $fileName);
    }

    
    
    private function mergeData13($data, $subData, $tbs, $fileCode, $fileDir) 
    {
        $res = []; 
        $lS = null;
        $i =-1;
        $totalOldConsume = 0;
        $totalNewConsume = 0;
        if(count($data[0])):
            $wattCost = $data[0][0]['wattCost'];
        else:
            $wattCost = 0;
        endif;
        $yearOldCost = 0;
        $yearNewCost = 0;       
        $totalCost = 0;        
        foreach($data[0] as $item):
            if($item['areaSection'] !== $lS):
                $i ++;
                $lS = $item['areaSection'];
                $res[$i] = ['areaSection' => $lS, 'lampData' => [] ];
            endif;
            $oldConsume =$item['hoursQuantity'] * $item['oldWatt'] / 1000; 
            $totalOldConsume += $oldConsume;
            $newConsume = $item['hoursQuantity'] * $item['newWatt'] / 1000;
            $totalNewConsume += $newConsume;
            $oldCost = $oldConsume * $item['wattCost'];
            $newCost = $newConsume * $item['wattCost'];
            $yearOldCost += $oldCost;
            $yearNewCost += $newCost;            
            $res[$i]['lampData'][] = ['oldLamp' => $item['oldLamp'], 'code' => $item['code'], 'hourPerDay' => $item['hourPerDay'], 'dayPerYear' => $item['dayPerYear'], 'oldWatt' => $item['oldWatt'],'newWatt' => $item['newWatt'], 'wattCost' => $item['wattCost'], 'quantity' => $item['quantity'], 'oldConsume' =>  number_format($oldConsume, 2, ",", "."), 'newConsume' =>  number_format($newConsume, 2, ",", "."), 'oldCost' => number_format($oldCost, 2, ",", "."), 'newCost' =>  number_format($newCost, 2, ",", "."), 'earn' =>  $oldCost - $newCost ];
        endforeach;
        unset($item);
        $yearEarn = $yearOldCost - $yearNewCost;
        $tbs -> MergeBlock ('sections', $res);
       
        for($i = count($data[1]) -1 ; $i >=0 ; $i --):
            $data[1][$i]['cost']  = floatval($data[1][$i]['unitPrice']) *  floatval($data[1][$i]['quantity']);  
        endfor;
       
        foreach($data[1] as $item):
            $totalCost += $item['cost'];
        endforeach;
        unset($item);
        
        $tbs -> MergeBlock ('costs', $data[1]);
        //$totalCost = $tbs -> Aggregate['cost:sum'];
        $tbs -> MergeField('totalCost', number_format($totalCost, 2, ',', '.') );
        $tbs -> MergeField('totalOldConsume', number_format($totalOldConsume, 2, ',', '.') );
        $tbs -> MergeField('totalNewConsume', number_format($totalNewConsume, 2, ',', '.') );
        $tbs -> MergeField('wattCost', number_format($wattCost, 2, ',', '.') );
        $tbs -> MergeField('yearOldCost', number_format($yearOldCost, 2, ',', '.') );
        $tbs -> MergeField('yearNewCost', number_format($yearNewCost, 2, ',', '.') );
        $tbs -> MergeField('yearEarn', number_format($yearEarn, 2, ',', '.'));
        $tbs -> MergeField('monthEarn',  number_format($yearEarn / 12, 2, ",", "."));
      
        $tbs -> MergeField('totalCost', $totalCost);
        
        $discountPrc = $subData['discount'];
        $discount = $totalCost * $discountPrc / 100;
        $payBack = number_format( ($yearEarn - $totalCost) / $totalCost, 2 ,",", ".");
        $tbs -> MergeField('payBack',  $payBack);
        $tbs -> MergeField('discountAmount',  number_format($discount, 2, ",", "."));
        $tbs -> MergeField('payAtOnce',  number_format($totalCost - $discount, 2, ",", "."));
        $tbs -> MergeField('earnPerc', ($totalCost == 0 ? 0 :  number_format($yearEarn * 100 / $totalCost, 2, ",", ".")));
        $tbs -> MergeField('payments', $subData['installments']);
        $monthPay = round($totalCost / $subData['installments'], 2, PHP_ROUND_HALF_EVEN);
        $tbs -> MergeField('monthPay', $monthPay);
        $tbs -> MergeField('pay1', $monthPay);
        $tbs -> MergeField('discountPrc', $discountPrc);
        $tbs -> MergeField('restPayments', $totalCost - $monthPay);
        $tbs -> MergeField('restPaymentsNo', $subData['installments'] - 1);
        
        
//        $tbs2 = new clsTinyButStrong;
//        $tbs2 -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
//        $tbs2 -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/lampCost.odt', OPENTBS_ALREADY_UTF8);
//        $tbs2 -> MergeBlock ('costs', $data[1]);    
//        $tbs2 -> MergeField ('totalCost', $totalCost);
//        $fileName = $fileDir . '/lampCost.odt';
//        $tbs2 -> Show( OPENTBS_DOWNLOAD, $fileName);
    }
    
    
    private function mergeData15($data, $subData, $tbs, $fileCode, $fileDir)
    {
        $this -> mergeData13($data, $subData, $tbs, $fileCode, $fileDir);
    }
}