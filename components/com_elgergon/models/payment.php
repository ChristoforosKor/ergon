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


class ElgergonModelPayment extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $idProjectState =  $state->get('idProjectState');
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select("pm.idJobDeal, pm.idProject, pm.idProjectState, pm.paymentDate, 
               pm.expireDate, pm.amount, pt.paymentType, idPaymentType, po.paymentOption, pm.idPaymentOption, pa.paymentAttribute, pm.comments, pm.id")
            ->from("#__elg_ergon_projectstates_jobdeals_payments pm")
            ->leftJoin("#__elg_ergon_paymenttypes pt on pm.idPaymentType = pt.id")
            ->leftJoin("#__elg_ergon_paymentoptions po on pm.idPaymentOption = po.id")
            ->leftJoin("#__elg_ergon_paymentattributes pa on pm.idPaymentAttribute = pa.id")
            ->where("pm.id = " . $state->get('id', 0));
        $dataO = $db->loadObject();
        $data->set2 = ($dataO == null ? DataUtils::getNullPayment(): $dataO);
        if($data->set2->idJobDeal > 0)
        {
            $query->clear();
            $query->select('jd.id, jd.idProjectState, jd.isNotSuccess, jd.competitor, jd.comments, jd.idProject, pt.projectType, cost, costvat, jd.idProposal, psp.proposalTitle')
                ->from("#__elg_ergon_projectstates_jobdeals jd")
                ->innerJoin("#__elg_ergon_projects p on p.id = jd.idProject")
                ->innerJoin("#__elg_ergon_projecttypes pt on pt.id = p.idProjectType")
                ->innerJoin("#__elg_ergon_projectstates_proposals psp on psp.id = jd.idProposal")
                ->where('jd.id =' . $data->set2->idJobDeal);
            $dataO = $db->loadObject();
            $data->set1 = ($dataO == null ? DataUtils::getNullJobDeal(): $dataO);
        }
        else
        {
             $data->set1 =  DataUtils::getNullJobDeal();
        }
        $data->projectHead = DataUtils::getProjectHead($db, $query, $data->set1->idProject);
        $state->set('data', $data);
        return $state;
    }
}
