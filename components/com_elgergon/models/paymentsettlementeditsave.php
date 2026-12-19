<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
// require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
// require 'datautils.php';
    
 require JPATH_COMPONENT_SITE . '/models/modelsavestep2.php';
 /**
  * Job deal save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelPaymentSettlementEditSave extends ModelSaveStep2 //ModelSave
 { 
    function setState(JRegistry $state) {
        $notStored = $state -> get('formData') -> notstored;
        $db =  $this -> getDB();
        $dH = $db -> setQuery("select idDeal, pc.payment_id from #__elg_deal_settlement_installment si "
                . "inner join #__elg_deal_settlement s on si.idSettlement = s.id  and si.id = $notStored->id "
                . "left join #__elg_deal_payment_connection pc on si.id = pc.connection_id and connection_type_id =2 ") ->loadObject();
        if($notStored -> idStatus == 0):
            $this -> makePay($db, $this ->getPayData($db, $notStored -> id ) );
        else:
            $this -> makeUnpay($db, $notStored -> id, $dH -> payment_id);
        endif; 
        $state -> set('idJobDeal', $dH -> idDeal);
        parent::setState($state);
    }
   
    /**
     * Returns settlement installment data for store
     * @param INT $id  installment id
     * @return Array One row object array 
     */
    private function getPayData($db, $id)
    {
        return $db -> setQuery("select s.idDeal, total, expireDate, idStatus, si.id, p.idSalesMan, ps.idProject, case when percentSalary is null then 0 else percentSalary end as percentSalary "
                . ", jd.cost as dealCost, jd.costVat, jd.insuranceCost, jd.commission, jd.extraFee, s.amount as amountSettlement, s.id as idSettlement  "
                . "from #__elg_deal_settlement_installment si "
                . "inner join #__elg_deal_settlement s on si.idSettlement = s.id  and si.id = $id "
                . "inner join #__elg_ergon_projectstates_jobdeals jd on jd.id =  s.idDeal "
                . "inner join #__elg_ergon_projects_projectsstates ps on jd.idProjectState = ps.id "
                . "inner join #__elg_ergon_projects p on p.id = ps.idProject") -> loadObject();
    }
    
    
    
    private function makePay( $db, $data )
    {
        $payments = JTable::getInstance('payment');
        $payments -> id = null;
        $payments -> idJobDeal = $data -> idDeal;
        $payments -> idPaymentType = 4;
        $payments -> idPaymentOption = 4;
        $payments -> idPaymentAttribute = null;
        $payments -> paymentDate = date('Y-m-d');
        $payments -> expireDate = $data -> expireDate;
        $payments -> amount =  $data -> total;
        $payments -> store();
         

        // type 2 is installments    
        $paymentConnection = JTable::getInstance('PaymentConnection');
        $paymentConnection -> payment_id = $payments -> id;
        $paymentConnection -> connection_id = $data -> id;
        $paymentConnection -> connection_type_id = 2;
        $paymentConnection -> insertWithUniqueKey();
        
        $db -> setQuery("update #__elg_deal_settlement_installment set idStatus = 1 where id = $data->id") -> execute(); 
        $n = $db -> setQuery("select count(*) from #__elg_deal_settlement_installment where idSettlement = $data->idSettlement ") -> loadResult();
       
        // salesman payments
       
        //The losses (commission, insuranceCost, extraFee, castVat) that corresponds to the setttlement value
        $dealValue = $data -> costVat + $data -> insuranceCost  + $data -> extraFee + $data -> dealCost;
        $dealLoss = $data -> costVat + $data -> insuranceCost + $data -> extraFee + $data -> commission;
        $settlementLoss = $dealLoss * $data -> amountSettlement / $dealValue;
       
        if ($n > 0):
            $installmentLoss = $settlementLoss / $n;
        else:
            $installmentLoss = 0;
        endif;
        $percent = $data -> percentSalary / 100;
        $workPayment = JTable::getInstance('workpayment');
        $workPayment -> id = null;
        $workPayment -> work_date = $payments -> paymentDate;
        $workPayment -> payment_date = null;
        $workPayment -> amount = ($payments -> amount - $installmentLoss) * $percent;
        $workPayment -> user_id = $data -> idSalesMan;
        $workPayment -> project_id = $data -> idProject;
        $workPayment -> percent = $percent;
        $workPayment -> fee = $installmentLoss;
        $workPayment -> store();
        
        
        // type 1 is  payments      
        $workPaymentConnection = JTable::getInstance('workpaymentconnection');
        $workPaymentConnection -> work_payment_id = $workPayment -> id;
        $workPaymentConnection -> connection_id = $payments -> id;
        $workPaymentConnection -> connection_type_id = 1;
        $workPaymentConnection -> insertWithUniqueKey();
        
    } 
    
    /**
     * Removes emloyee payment
     * @param JDatabaseDriver $db Database connection
     * @param INT $id Id of intallment
     * @param INT $payment_id id of payment
     */
    private function makeUnpay($db, $id,  $payment_id)
    {
        if($payment_id > 0):
            
            $ids = $db -> setQuery ("select wp.id,count(*)  as cnt from #__elg_work_payment_connection wpc "
                . "inner join #__elg_work_payment wp on wpc.work_payment_id = wp.id and  wpc.connection_type_id =1 and  wpc.connection_id = $payment_id "
                . "group by wp.id having count(*) = 1" ) ->  loadColumn(0);
            if ( count($ids) > 0 ):
                $db -> setQuery('delete from #__elg_work_payment where id in (' . implode(',', $ids) . ')' ) -> execute(); 
            endif;
            $db-> setQuery("delete from #__elg_work_payment_connection where connection_id = $payment_id") -> execute();
            $db -> setQuery("delete from #__elg_ergon_projectstates_jobdeals_payments where id = $payment_id") -> execute();
        endif;
        $db -> setQuery("update #__elg_deal_settlement_installment set idStatus =0 where id = $id") -> execute();
    }
    
   
}