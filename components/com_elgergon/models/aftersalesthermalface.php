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

        
 class ElgergonModelAfterSalesThermalFace  extends JModelDatabase { 
    public function getState() 
    {
        
        $state = parent::getState();
        $idProjectProjectState = $state->get('idProjectState');
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('ap.id, idProjectState, areLambadesOk, isMarblePointDry, isCustomerRegulationInformed,
            isCustomerVatoInformed, isTubeAntennas, isMastichTapNeed, mp.mastichpoint, areDangareousPoint, isCleanUpOk, 
            isThermalVisualOk, isOpticalVisualOk, isSignPlaced, gp.garbagePlace, afComments, cover, isFloorFillOk, isDryIfNeededOk, isLowerPolysterineOk, 
            isVismataOk, gluekind, isEdgeOk, isEdgeRightMethodOk, systemtype, colorcode')
                ->from('#__elg_ergon_aftersales_thermalface ap ')
                ->leftJoin('#__elg_ergon_mastichpoint mp on ap.idMastichPoint = mp.id ')
                ->leftJoin('#__elg_ergon_garbageplace gp on gp.id = ap.idGarbagePlace ')
                ->leftJoin('#__elg_ergon_afcover afc on afc.id = ap.idCoverAreaMaterial')
                ->leftJoin('#__elg_ergon_afsystemtype st on st.id = ap.idSystem')
                ->where('idProjectState = ' . $idProjectProjectState);
        $data = new stdClass();
        $data->afterSales = $db->loadObject();
        $data->afterSalesCustomer = Utils::getAfterSalesCustomer($db, $idProjectProjectState);
        $data->afterSalesInfo = Utils::getAfterSalesInfo($db, $idProjectProjectState);
        $data->afterSalesProtocol = DataUtils::getProposalSelected($db, $state->get('idProject'));
        $state->set('data',$data);
        return $state;
    }
       
}
?>