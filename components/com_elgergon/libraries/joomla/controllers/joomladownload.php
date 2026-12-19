<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/views/download/view.download.php';

 /**
  * elgergon controller that downloads files.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
abstract class JoomlaDownload extends JControllerBase
{
    protected $view;
    protected $state;
    public function __construct(\JInput $input = null, \JApplicationBase $app = null) 
    {
        parent::__construct($input, $app);
        $this->view = 'download';
        $this->state = new JRegistry();
        $id = $this->input->getInt('id', 0);
        $this->state->set('id', $id);
    }   
}
?>
