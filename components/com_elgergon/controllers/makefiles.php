<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontroller.php';

 /**
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_aggregate.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/notifications/notificatorimmediatelyfactory.php';
**/
 /**
  * elgergon controller that saves customers's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  *
  */
class ElgergonControllerMakeFiles extends ItemController
 {
    public function execute()
    {
        $this -> basicData['idType'] = $this -> input -> getInt('idType', 0);
        $this -> basicData['idProject'] = $this -> input -> getInt('idProject', 0);
        parent::execute();
        $state = $this -> model -> getState();
        $this -> redirectUrl = $this -> commonUrl .'&Itemid=112&&view=proposalpaylist&idProjectState=' . $this -> basicData['id'] . '&idProject=' . $state -> get ('idProject') . '&idStep=7';
    }  
 }