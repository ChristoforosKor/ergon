<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 /**
  * Phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class ElgErgonViewPM extends ItemView
{
      
    public function render () 
    {
        $data = $this -> state -> get ('data');
        $this -> form = $data['form'];
        $messages =  $data ['pmConversation'];
        
        $id = $data ['id'];
        $this -> connection_id = $this -> state -> get('connection_id');
        $this -> pm_connection_type_id = $this -> state -> get('pm_connection_type_id', 2);
        if(count($messages) > 0) :
            $this -> m1 = $messages [0];
            $this -> messages = array_slice($messages, 1);
            $this -> current_pm_id = $id;
        else:
            $this -> m1 = [];
            $this -> messages = [];
            $this -> current_pm_id = 0;
        endif;
        return parent::render();
    }   
        
}