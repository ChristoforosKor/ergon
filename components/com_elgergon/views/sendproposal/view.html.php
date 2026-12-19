<?php
/**
 * e-logism's ergon
 * @copyright (c) 2016, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/php/joomla/e-logism/views/view.php';
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Send proposal to client.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewSendProposal extends View
{
    public function render () 
    {
        $this -> form = $this -> state -> get('forms')['message'];
        $this -> dataProjectHead = $this -> state -> get('data')['dataProjectHead']; 
        return parent::render();
    }
}