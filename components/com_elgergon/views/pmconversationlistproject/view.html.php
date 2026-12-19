<?php
/**
 * e-logism's Messages
 * @copyright (C) 2016, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/views/pmconversationlist/view.html.php';

 /**
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class ElgErgonViewPMConversationListProject extends ElgErgonViewPMConversationList
{
    
    protected function getDataUrl()
    {
        return 'index.php?option=com_elgergon&view=pmconversationlistprojectdata&controller=pmconversationlistprojectdata';
    }
    
    protected function getViewLayout()
    {
        return 'pmconversationlistproject';
    }
    
    protected function showRecieverFilter()
    {
        $all = $this -> state -> get('sendData')['all'];
        if($all == 1 ):
            return true;
        else:
            return false;
        endif;
            
    }
}