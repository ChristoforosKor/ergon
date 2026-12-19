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

        
  class ElgergonModelAfterSalesGutter extends JModelDatabase { 
    public function getState() 
    {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $idProjectProjectState = $state->get('idProjectState');
        $query->select('a.id, isSiliconOK, isPolyourethanOk, isGradePlacedOk, isGutterCollectorOk
, supportType, supportDistance, tileGutterDistance, isNotGradeInformed, isGutterChecked
, isGutterCheckedOnCustomer, isOpticalImageOk, isSignPlacedOk, garbagePlace, idProjectState, afComments')
                ->from('#__elg_ergon_aftersales_gutter a ')
                ->innerJoin('#__elg_ergon_guttersupporttypes gs on gs.id = a.idSupportType ')
                ->innerJoin('#__elg_ergon_supportdistance sd on sd.id = a.idSupportDistance' )
                ->innerJoin('#__elg_ergon_garbageplace gb on gb.id = a.idGarbagePlace')
                
                ->where('idProjectState = ' . $idProjectProjectState);
        $data = new stdClass();
        $data->afterSales = $db->loadObject();
        $data->afterSalesCustomer = Utils::getAfterSalesCustomer($db, $state->get('idProjectState'));
        $data->afterSalesInfo = Utils::getAfterSalesInfo($db, $idProjectProjectState);
        $data->afterSalesProtocol = DataUtils::getProposalSelected($db, $state->get('idProject'));
        //$contract = DataUtils::getContractData($db, $state->get('idProject'));
        
        
        $state->set('data',$data);
        return $state;
        
       



    }
    
}
?>