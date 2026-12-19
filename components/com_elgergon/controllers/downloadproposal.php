<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require_once JPATH_COMPONENT_SITE . '/libraries/joomla/controllers/joomladownload.php';
    require_once JPATH_COMPONENT_SITE . '/models/proposal.php';
    require_once JPATH_COMPONENT_SITE . '/views/download/view.download.php';
 /**
  * elgergon controller that downloads proposla files.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerDownloadProposal extends JoomlaDownload
{
    public function execute() 
    {
        $model = new ElgergonModelProposal();
        $model->setState($this->state);
        $view = new ElgErgonViewDownload($model);
        $view->render();
        exit();
    }
    
    public function redirect() {}
}
