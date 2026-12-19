<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontroller.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_aggregate.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/notifications/notificatorimmediatelyfactory.php';

 /**
  * elgergon controller that saves customers's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  *
  */
class ElgergonControllerProposalMakeFile extends ItemController{
     public function execute()
    {
        parent::execute();
        
        $idProposal = $this->input->getString('idp','');
        if($idProposal != '')
        {
            $state = $this -> model -> getState();
            $discount = $this -> input ->getFloat('disc', 0);
            $state -> set('discount', $discount);
            $installments = $this -> input -> getInt('installments', 0);
            $state -> set('installments', $installments);
            $fileDir  = DataUtils::getDirectory2Save( 'files', $state -> get( 'idProject' ) );
            $table = JTable::getInstance('proposal');
            $projectData = $this ->getProjectData($idProposal);
            if($idProposal == -1):
                $fileName = $this -> makeEnergyFile( $this -> basicData['idProject'], $fileDir );
                $table -> idProposalType = 2;
            else:
                $fileName = $this -> makeProposal($state, $fileDir, $projectData);
                $table -> idProposalType = 1;
            endif;
            
            $table -> id = null;
            $table -> idProjectState = $this->basicData['idProjectState'];
            $table -> idProject = $this->basicData['idProject'];
            $table -> proposalFile = $fileName;
            $table -> proposalTitle = $projectData -> proposal .'_' . $projectData -> typeCode . '.' . $projectData -> proposalCode;
            $table -> sheetFile  = null;
            $table -> comments = null;
            $table -> discount = $discount;
            $table -> installments = $installments;
            $table -> store();          
        }
        $this -> redirectUrl = $this -> commonUrl .'&view=proposals&idProjectState=' . $this -> basicData['idProjectState'] . '&idProject=' . $this -> basicData['idProject'];

    }

    private function makeEnergyFile($idProject, $fileDir)
    {
        $filePath = $fileDir . '/' . 'energy' .$idProject . '_' . date('dmYHis') .'.xlsx';
        copy(JPATH_SITE .'/media/com_elgergon/proposalstemplates/energytemplate.xlsx', $filePath);
        return str_replace(JPATH_SITE, '', $filePath);
    }

    private function getProjectData($idProposal)
    {
        $db = JFactory::getDbo();
        $query = $db -> getQuery(true);
        $query -> clear();
        $query -> select("pt.proposalCode as typeCode, p.proposalCode, p.idProposalType, p.proposal")
            -> from("#__elg_ergon_proposal p")
            -> innerJoin("#__elg_ergon_proposaltype pt on p.idProposalType = pt.id and p.id = " . $idProposal);
        $db -> setQuery($query);
        return $db -> loadObject();
    }
    
    
    private function makeProposal($state, $fileDir, $projectData)
    {
                       
            $proposalCode = $projectData -> typeCode . "." . $projectData -> proposalCode;
            $proposalData = $state -> get('data') -> proposalData;
            $code = CommonUtils::getNumWithZeros($proposalData -> id, 6);
            
            $dn = date('Y-m-d');
            $cd = CommonUtils::getDateFormated($dn, 'dmY');
            $proposalfullname= $proposalData -> surname . ' ' . $proposalData -> firstName;
            $proposaltelephone= $proposalData -> telephone;
            $proposaldate=  CommonUtils::getDateFormated($dn);
            $codePart= '.' . $cd . '.' . $code;
            
            $tbs = new clsTinyButStrong;
            $tbs -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
            $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/projects/' .$proposalCode . '.odt', OPENTBS_ALREADY_UTF8);
            $tbs -> MergeField('proposalfullname', $proposalfullname );
            $tbs -> MergeField('proposaltelephone', $proposaltelephone );
            $tbs -> MergeField('proposaldate', $proposaldate );
            $tbs -> MergeField('proposalcode', $codePart );
            $tbs -> MergeField( 'projectAddress', $proposalData -> projectAddress);
            $tbs -> MergeField( 'projectCity', $proposalData -> projectCity);
            $tbs -> MergeField( ' profession', $proposalData -> profession);
            $tbs -> MergeField( 'customerAddress', $proposalData -> customerAddress);
            $tbs -> MergeField( 'zipCode', $proposalData -> zipCode);
            $tbs -> MergeField( 'customerCity', $proposalData -> customerCity);
            $tbs -> MergeField( 'email',  $proposalData -> email);
            $tbs -> MergeField( 'vatNo',  $proposalData -> vatNo);
            $tbs -> MergeField( 'taxOffice',  $proposalData -> taxOffice);
            
            $projectData =  $state -> get('data') -> projectData;
            $method = 'mergeData' . $projectData -> idProposalType;
            if(method_exists($this, $method)): //////////////////////////////////// select method based on proposal type
                $projectData =  $this -> $method($state -> get('data') -> projectData, $state, $tbs);
            else:
                $projectData = $state -> get('data') -> projectData;
            endif;
            $fileName = $fileDir . '/' . $proposalCode . '.' . $cd . '.' . $code . '.odt';
            $tbs -> Show( OPENTBS_FILE, $fileName);
            return str_replace(JPATH_SITE, '', $fileName);
    }

    
    
    private function mergeData13($data, $state, $tbs) {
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
            $data[1][$i]['cost']  = floatval($data[1][$i]['quantity']) * floatval($data[1][$i]['unitPrice']);  
        endfor;
       
        $tbs -> MergeBlock ('costs', $data[1]);
        $totalCost = $tbs -> Aggregate['cost:sum'];
        $payments = $state -> get('installments');
        $tbs -> MergeField('totalOldConsume', number_format($totalOldConsume, 2, ',', '.') );
        $tbs -> MergeField('totalNewConsume', number_format($totalNewConsume, 2, ',', '.') );
        $tbs -> MergeField('wattCost', number_format($wattCost, 2, ',', '.') );
        $tbs -> MergeField('yearOldCost', number_format($yearOldCost, 2, ',', '.') );
        $tbs -> MergeField('yearNewCost', number_format($yearNewCost, 2, ',', '.') );
        $tbs -> MergeField('yearEarn', number_format($yearEarn, 2, ',', '.'));
        $tbs -> MergeField('monthEarn',  number_format($yearEarn / 12, 2, ",", "."));
        $tbs -> MergeField('totalCost', $totalCost);
        $discountPrc = $state -> get('discount');
        $discount = $totalCost * $discountPrc / 100;
        $tbs -> MergeField('discountAmount',  number_format($discount, 2, ",", "."));
        $tbs -> MergeField('payAtOnce',  number_format($totalCost - $discount, 2, ",", "."));
        $tbs -> MergeField('earnPerc', ($totalCost == 0 ? 0 :  number_format($yearEarn * 100 / $totalCost, 2, ",", ".")));
        $tbs -> MergeField('payments', $payments);
        $monthPay = round($totalCost / $payments, 2, PHP_ROUND_HALF_EVEN);
        $tbs -> MergeField('monthPay', $monthPay);
        $tbs -> MergeField('pay1', $monthPay);
        $tbs -> MergeField('discountPrc', $discountPrc);
        $tbs -> MergeField('restPayments', $totalCost - $monthPay);
    }
    
    private function mergeData15($data, $state, $tbs) {
        $this -> mergeData13($data, $state, $tbs);
    }
}

