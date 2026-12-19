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

        
 class ElgergonModelAfterSalesProtocol  extends JModelDatabase { 
    public function getState() 
    {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
         $idProjectProjectState = $state->get('idProjectState');
        $query->select('ap.id, isEpoxydeNeed, epoxydPoint, isTubeNeedTaped, isTubeNeddTapedComment, pp.parapettype, isMastichTapNeed, isPillarPaintNeeded
            , mp.mastichpoint, isPointWaterCover, isProblemRoofMoliva, isAluminumGutterPlaced, isPointWaterLake
            ,  bl.jointBesideLevels, isDoubleMembrane, isCleanUpOk, isLadderCleaned, isOpticalVisualOk, isSignPlaced
            ,gp.garbagePlace, idProjectState, isPillarPaintNeeded, isSpogRemoved, afComments ')
                ->from('#__elg_ergon_aftersales_protocol ap ')
                ->leftJoin('#__elg_ergon_parapettype pp on ap.idParapetPoint = pp.id ')
                ->leftJoin('#__elg_ergon_epoxydpoint ep on ap.idEpoxydPoint = ep.id ')
                ->leftJoin('#__elg_ergon_mastichpoint mp on ap.idMastichPoint = mp.id ')
                ->leftJoin('#__elg_ergon_jointbesidelevels bl on bl.id = ap.idBesidePoint')
                ->leftJoin('#__elg_ergon_garbageplace gp on gp.id = ap.idGarbagePlace ')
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