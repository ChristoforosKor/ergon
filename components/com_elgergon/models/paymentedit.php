<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPaymentEdit extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $inp = JFactory::getApplication()->input;
        $idProposal = $inp->getInt('idProposal', 0);
        $id = $state->get('id', 0);
        $db = $this->getDb();
        $table = JTable::getInstance('payment');
        $form['payment'] = JForm::getInstance('payment', Utils::getDefaultFormPath() .'/payment.xml');
        $payments = 0;
        if($id >0):
            $jr = $table->load($id);
            if($jr !== true):
                exit('no valid job deal found for the given payment');
            endif;
            $idJobDeal = $table->idJobDeal;
        else:      
            $idJobDeal = $inp->getInd('idJobDeal',0);
            if($idJobDeal <=0):
                exit('idJobDeal not provided');
            endif;
            $table->idJobDeal = $idJobDeal;
            $query = $db -> getQuery(true);
            $db -> setQuery($query);           
            $query -> select('count(*) as cnt, sum(amount) as payments')
                   -> from('#__elg_ergon_projectstates_jobdeals_payments') 
                   -> where("idJobDeal=$idJobDeal");
            $pRes = $db->loadAssoc();
            if($pRes['cnt'] == 0):
                $table->idPaymentType = 1; //advanced payments
            endif;
            $payments = $pRes['payments'];
        endif;
        $form['payment'] -> bind($table);
        $form['payment'] -> setValue('idJobDeal', null, $idJobDeal);
        $state -> set('forms', $form);
        $query = $db -> getQuery(true);
        $query -> clear();
        $db -> setQuery($query);
        $query -> select('jd.idProject, jd.idProposal, ifNull(jd.cost,0) + ifNull(jd.costVat, 0) + ifNull(jd.insuranceCost, 0) + case jd.isExtraFeeSplitable when 1 then jd.extraFee else 0 end  as total, ifNull(p.installments, 0) as installments  ') 
                -> from('#__elg_ergon_projectstates_jobdeals jd ')
                -> leftJoin('#__elg_ergon_projectstates_proposals p on jd.idProposal = p.id')
                -> where('jd.id=' . $idJobDeal);
        $resd = $db -> loadObject();
        
        if($resd != null):
            $idProject = $resd -> idProject;
            $idProposal = $resd -> idProposal;
            $total = $resd -> total;
            $installments = $resd -> installments;
        else:
            $idProject = 0;
            $idProposal = 0;
            $total = 0;
            $installments = 0;
        endif;    
        $data = new stdClass();
        $data -> remain = $total - $payments;
        $data -> installments = $installments;
        $data -> projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        $query -> clear();
        $query -> select('proposalTitle') -> from('#__elg_ergon_projectstates_proposals') -> where('id=' . $idProposal);
        $proposalTitle = $db -> loadResult();
        $data -> proposalTitle = ($proposalTitle == '' ? '' : $proposalTitle);
        $state -> set('data', $data);
        return $state;
    }
}