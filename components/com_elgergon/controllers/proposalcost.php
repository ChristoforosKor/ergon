<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontroller.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_aggregate.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/notifications/notificatorimmediatelyfactory.php';

 /**
  * elgergon controller that saves customers's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  *
  */
class ElgergonControllerProposalCost extends ItemController
 {
    public function execute()
    {
        parent::execute();
        $state = $this -> model -> getState();
        $data = $state -> get('data')[0];
        $this -> redirectUrl = $this -> commonUrl .'&view=proposals&idProjectState=' . $data ['idProjectState'] . '&idProject=' . $data['idProject'] . '&idStep=47';
    }

}

