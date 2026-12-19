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

        
class ElgergonModelAfterSalesFloorElevation extends JModelDatabase { 
    public function getState() 
    {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $idProjectProjectState = $state->get('idProjectState');
        $query->select('ap.id,
    productionDate,
    idCarbobeton,
    isPerimetricFilmOk,
    isJointInternalOk,
    internalJointPlace,
    isJointExternalOk,
    extrnalJointPlace,
    isGutterCheckOk,
    isCustomerDryInformed,
    isOpticalImageOk,
    glueUsed,
    tileSizeAndQuality,
    resinOption,
    timeBetweenBetonAndTiles,
    hasHydraulicPhotoDeliverd,
    isSignPlacedOk
            ,gp.garbagePlace, idProjectState, afComments ')
                ->from('#__elg_ergon_aftersales_floorelevation ap ')
                ->innerJoin('#__elg_ergon_resinoption r on ap.idResin = r.id')
                ->innerJoin('#__elg_ergon_garbageplace gp on gp.id = ap.idGarbagePlace ')
                ->where('idProjectState = ' . $idProjectProjectState);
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