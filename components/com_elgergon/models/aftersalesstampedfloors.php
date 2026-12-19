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

        
  class ElgergonModelAfterSalesStampedFloors  extends JModelDatabase{ 
    public function getState() 
    {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $idProjectProjectState = $state->get('idProjectState');
        $query->select('a.id, bt.betonType, bt2.betonType as garbilobeto, isShipmentPhotoOk, betonQuantity, fiberQuantity
, color, dilution, tempereratureBeton, temperatureFinishing, moistureDuringFinish, timeBetweenWashAndFinish
, jointDimension, isSignPlaced, isOpticalVisual, isOpticalVisual, garbagePlace, idProjectState, isJoinDimensionOk, betonFactory, afComments')
        ->from('#__elg_ergon_aftersales_stampedfloor a')
        ->innerJoin('#__elg_ergon_betontype bt on bt.id = a.idBeto')
        ->innerJoin('#__elg_ergon_betontype bt2 on bt2.id = a.idGarbiloBeto')
        ->innerJoin('#__elg_ergon_jointdimension as jd on jd.id = a.idJointDimension')
        ->innerJoin('#__elg_ergon_garbageplace gp on gp.id = a.idGarbagePlace')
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