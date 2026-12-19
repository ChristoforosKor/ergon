<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 include JPATH_COMPONENT_SITE . '/models/exportlampsresponse.php';
 include JPATH_COMPONENT_SITE . '/views/exportlampsresponse/view.json.php';
 /**
  * elgergon controller that saves call's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage site
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerExportLampsResponse extends JControllerBase
{
    public function execute() 
    {
        $resp = json_decode( $this -> input -> getString( 'resp' ),  true );
        $model = new ElgergonModelExportLampsResponse();
        $state = new JRegistry();
        $state -> set ('data', ['resp' => $resp]);
        $model -> setState($state);
        $view = new elgergonViewExportLampsResponse($model);
        echo $view -> render();
    }
      public function redirect(){}
}