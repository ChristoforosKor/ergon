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


class ElgergonModelJobDeal extends JModelDatabase{ 
    
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this -> getDb();
        $query = $db -> getQuery();
        $query -> clear();
        $idProjectState =  $state -> get('idProjectState');
        $idJobDeal =  $state -> get('id', 0);
        if($idJobDeal == 0)
        {
            $idJobDeal = $this -> getRecentIdJobFromState($db, $idProjectState);
        }
        $query -> select("j.id as idDeal, j.idProjectState, p.id as idProject, j.competitor, j.isNotSuccess, pt.projectType, j.cost, j.costvat, j.insuranceCost,
            fp.financialProgram,p.idFinancialProgram, c.surname, c.firstname, pr.profession, bn.bank,ep.externalPartner, c.telephone, c.email, c.mobile,
            ps.stateDate, ps.stateComments, j.idProposal, ps.stateComments, j.kefkod, j.commission, j.extraFee, percentSalary, isExtraFeeSplitable, j.discount")
            -> from("#__elg_ergon_projectstates_jobdeals j")
            -> innerJoin("#__elg_ergon_projects p on j.idProject = p.id")
            -> innerJoin("#__elg_ergon_projects_projectsstates ps on j.idProjectState = ps.id")
            -> innerJoin("#__elg_ergon_projecttypes pt on p.idProjectType = pt.id")
            -> innerJoin("#__elg_ergon_customers c on p.idCustomer = c.id")
            -> leftJoin("#__elg_ergon_profession pr on c.idProfession = pr.id")
            -> leftJoin("#__elg_ergon_financialsprograms fp on p.idFinancialProgram = fp.id")
            -> leftJoin("#__elg_banks bn on p.idBank = bn.id")
            -> leftJoin("#__elg_ergon_externalpartners ep on p.idBankContact = ep.id")
            -> where('j.id=' . $idJobDeal) ;
        $db -> setQuery($query);
        $dataO = $db -> loadObject();
        $data -> set1 = ($dataO == null ? DataUtils::getNullJobDeal(): $dataO);
        $query -> clear();
        $query  -> select("pm.id, pm.idJobDeal, pm.idProject, pm.idProjectState, pm.paymentDate, pm.expireDate, pm.amount, pt.paymentType, po.paymentOption,pm.idPaymentOption, pa.paymentAttribute, pm.idProposal, pm.comments")
                -> from("#__elg_ergon_projectstates_jobdeals_payments pm")
                -> leftJoin("#__elg_ergon_paymenttypes pt on pm.idPaymentType = pt.id")
                -> leftJoin("#__elg_ergon_paymentoptions po on pm.idPaymentOption = po.id")
                -> leftJoin("#__elg_ergon_paymentattributes pa on pm.idPaymentAttribute = pa.id")
                -> where("pm.idJobdeal=$idJobDeal");
        $db -> setQuery($query);
        $data -> set2 = $db->loadObjectList();
        $data -> projectHead = DataUtils::getProjectHead($db, $query, $data -> set1 -> idProject);
        $data -> settlements = DataUtils::getDealSettlements($db, $data -> set1 -> idDeal);
        $state -> set('data', $data);
        return $state;
    }
    
    private function getRecentIdJobFromState($db, $idProjectState)
    {
        $query = $db->getQuery();
        $query->clear();
        $query->select('j.id')->from('#__elg_ergon_projectstates_jobdeals j')
                ->innerJoin('#__elg_ergon_projects_projectsstates p on j.idProjectState = p.id and p.id = ' . $idProjectState)
                ->order('p.stateDate desc')
                ->limit(0,1);
        $res = $db->loadResult();
        $query->clear();
        return $res;
    }
}