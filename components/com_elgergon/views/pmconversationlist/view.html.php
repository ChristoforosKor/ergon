<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemview.php';
 /**
  * Phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class ElgErgonViewPMConversationList extends ItemView
{
    
    public function render () 
    {
        $this -> npfilters = $this -> state -> get('forms')['conversationlist'];
        $this -> setLayout( $this -> getViewLayout('pmconversationlist') );
        $this -> dataURL = $this -> getDataUrl();
        JFactory::getDocument() ->addStyleSheet('media/com_elgergon/css/bootstrap-table.min.css');
        return parent::render();
    }   
    
    protected function getViewLayout() 
    {
        return 'pmconversationlist'; 
    }
    
    protected function showSenderFilter()
    {
        return true;
    }
    
    protected function showRecieverFilter()
    {
        return true;
    }
    
    protected function getDataUrl()
    {
        return 'index.php?option=com_elgergon&view=pmconversationlist&controller=pmconversationlist';
    }
}