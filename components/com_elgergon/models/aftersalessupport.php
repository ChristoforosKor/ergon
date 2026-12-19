<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 /**
  * Stamped Floor edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelAfterSalesSupport extends JModelDatabase{ 
    
    public function getState() 
    {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('a.id, isSurfaceOk, isBondageMembraneOk, isBondageMembraneColorOk,
isBondageMembraneGutterOk, isBondageMembraneAirOk, isBondageMembraneOverhungOk,
isPilarOk, isGutterEntranceOk, isThermalVisualOk, isSignPlaced, idProjectState, isMastichOk, gp.garbagePlace, afComments')
        ->from('#__elg_ergon_aftersales_support a')
        ->innerJoin('#__elg_ergon_garbageplace gp on gp.id = a.idGarbagePlace')
        ->where('idProjectState = ' . $state->get('idProjectState'));
        $data = new stdClass();
        $data->afterSales = $db->loadObject();
        $state->set('data',$data);
        return $state;
    }
}
?>