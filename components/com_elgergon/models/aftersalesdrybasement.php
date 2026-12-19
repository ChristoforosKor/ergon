<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Stamped Floor edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelAfterSalesDryBasement extends JModelDatabase { 
    public function getState() 
    {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
         $idProjectProjectState = $state->get('idProjectState');
        $query->select('ap.id,
    isJettingOk,
    isHairPinsRemoved,
    isAntiCorrosionExists,
    sideMethod,
    isArmodiakopiComleted,
    isDrainageCompleted,
    isSupportStandrd,
    supportType,
    isOpticalVisualOk,
    isSignPlacedOk
            ,gp.garbagePlace, idProjectState, ifNull(relativeFile,\'\') as relativeFile, afComments ')
                ->from('#__elg_ergon_aftersales_drybasement ap ')
                ->innerJoin('#__elg_ergon_garbageplace gp on gp.id = ap.idGarbagePlace ')
                ->where('idProjectState = ' . $state->get('idProjectState'));
        $data = new stdClass();
        $data->afterSales = $db->loadObject();
        $data->afterSalesCustomer = Utils::getAfterSalesCustomer($db, $state->get('idProjectState'));
         $data->afterSalesInfo = Utils::getAfterSalesInfo($db, $idProjectProjectState);
        $data->afterSalesProtocol = DataUtils::getProposalSelected($db, $state->get('idProject'));
        $state->set('data',$data);
        return $state;
    }
}
?>