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
 
 class ElgergonModelPaymentEditSave extends ModelSaveStep2 //ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);   
        $fName = 'makePaymentType' . $this -> data -> payment -> idPaymentType;
        
        if(method_exists($this, $fName)):
            $continue = $this->$fName($state);
        else:
            $continue = true;
        endif;
        if(!$continue):
            $state->set('idJobDeal', $this->tables['payment']->idJobDeal);
            parent::setState($state);
            return;
        endif;
        $dt = DateTime::createFromFormat('d /m /Y', $this->tables['payment']->paymentDate);
        $this->tables['payment']->paymentDate = $dt->format('Y-m-d');
        if($this->tables['payment']->expireDate != '')
        {
            $dt = DateTime::createFromFormat('d /m /Y', $this->tables['payment']->expireDate);
            if(is_object($dt))
            {
                $this->tables['payment']->expireDate = $dt->format('Y-m-d');
            }
        }
        $this -> tables['payment'] -> store();
        $state->set('idJobDeal', $this->tables['payment']->idJobDeal);
        $db = $this -> getDb();
        $idProjectType = $db -> setQuery('select idProjectType from #__elg_ergon_projects_projectsstates ps inner join #__elg_ergon_projectstates_jobdeals jd on jd.idProjectState = ps.id  and jd.id = ' . $this -> tables['payment'] -> idJobDeal . ' inner join #__elg_ergon_projects p on ps.idProject = p.id') -> loadResult();
        if($idProjectType == 16):
            $this -> paySalesManCash($db, $this -> tables['payment'] -> id);
        endif;
        parent::setState($state);
    }
    
    /**
     * Installment payment 
     * @param Oject $data Payment data
     * @return boolean return false to stop further proccessing of the payment
     */
    private function makePaymentType4($data)
    {
        $payment = $this -> tables['payment'];
        $dt = new DateTime();
        $sDate = DateTime::createFromFormat('d /m /Y', $payment -> paymentDate);
        $settlement = JTable::getInstance('settlement');
        $settlement -> id = null;
        $settlement -> idDeal = $payment -> idJobDeal;
        $settlement -> amount = $payment -> amount;
        $settlement -> rate = 0;
        $settlement -> sDate = $sDate -> format('Y-m-d');
        $settlement -> idType = 1;
        $settlement -> store();
        $formData = $data -> get('formData');
        $ino = $formData -> notstored ->installments;
        $iamount = $payment -> amount / $ino;
        
        $installments = JTable::getInstance('SettlementInstallment');
        for($i = $ino; $i > 0;  $i--):
            $installments -> id = null;
            $installments -> idSettlement = $settlement -> id;
            $installments -> amount = $iamount;
            $installments -> interest = 0;
            $installments -> total = $iamount;
            $sDate -> add(new DateInterval('P1M'));
            $installments -> expireDate = $sDate -> format('Y-m-d');
            $installments -> rakeOff = 0;
            $installments -> idStatus = 0;
            $installments -> store();
        endfor;
        return false;
    }
    
    /**
     * for lamps projects. Stores the sales man percent for payments that are not installments
     * @param JDatabaseDriver $db The database connection
     * @param INT $payment_id The id of the payments table
     */
    private function paySalesManCash($db, $payment_id)
    {
        $data = $db -> setQuery("select jdp.amount, jdp.paymentDate, p.idSalesMan, ps.idProject, case when percentSalary is null then 0 else percentSalary end as percentSalary
                , jd.cost, jd.commission, jd.insuranceCost, jd.extraFee, jd.costVat
                from #__elg_ergon_projectstates_jobdeals_payments jdp 
                inner join #__elg_ergon_projectstates_jobdeals jd on jd.id = jdp.idJobDeal  and jdp.id = $payment_id
                inner join #__elg_ergon_projects_projectsstates ps on ps.id  = jd.idProjectState
                inner join #__elg_ergon_projects p on p.id = ps.idProject") -> loadObject();
        $workPayment = JTable::getInstance('workpayment');
        $projectLoss = $data -> commission +  $data -> insuranceCost + $data -> extraFee + $data -> costVat;
        $workPayment -> id = null;
        $workPayment -> work_date = $data -> paymentDate;
        $workPayment -> payment_date = null;
        $projectTotal = $data -> cost + $data -> insuranceCost + $data -> extraFee + $data -> costVat;
        $projectEarn = $data -> cost - $data -> commission;
        $workPayment -> amount = $projectEarn   * $data -> percentSalary * $data -> amount / (100 * $projectTotal); //The percentage of payment in the project is the percentge of total pay for the sales man
        $workPayment -> user_id = $data -> idSalesMan ;
        $workPayment -> project_id = $data -> idProject ;
        $workPayment -> percent = $data -> percentSalary / 100 ;
        $workPayment -> fee = $projectLoss * $data -> amount / $projectTotal;
        $workPayment -> store();
        
        
        // type 1 is payments table    
        $workPaymentConnection = JTable::getInstance('workpaymentconnection');
        $workPaymentConnection -> work_payment_id = $workPayment -> id;
        $workPaymentConnection -> connection_id = $payment_id;
        $workPaymentConnection -> connection_type_id = 1;
        $workPaymentConnection -> insertWithUniqueKey();
    }
}