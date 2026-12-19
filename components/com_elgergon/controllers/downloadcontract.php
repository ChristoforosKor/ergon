<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require_once JPATH_COMPONENT_SITE . '/libraries/joomla/controllers/joomladownload.php';
    require_once JPATH_COMPONENT_SITE . '/models/contract.php';
    require_once JPATH_COMPONENT_SITE . '/views/download/view.download.php';
 /**
  * elgergon controller that downloads proposla files.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerDownloadContract extends JoomlaDownload
{
    public function execute() 
    {
        $model = new ElgergonModelContract();
        $type = $this->input->getString('type','contract');
        $this->state->set('type', $type);
        $model->setState($this->state);
        $view = new ElgErgonViewDownload($model);
        $view->render();
        exit();
    }
    
    //public function redirect(){}
}
