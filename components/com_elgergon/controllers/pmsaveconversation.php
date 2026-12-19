<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * ELG pm controller that saves pmessage replies.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  */

class ElgergonControllerPMSaveConversation extends JControllerBase
{
     public function execute() 
     {
        $state = new jRegistry( $this -> input);
        require_once JPATH_SITE . '/components/com_elgergon/models/' . $this -> input -> get('basicData', null, 'ARRAY')['model']  . '.php';
        $modelClass = Utils::COMPONENT_NAME . 'Model' . $this -> input -> get('basicData', null, 'ARRAY')['model'];
        $model = new $modelClass($state);  
        $state -> set (
                'sendData', [
                'user_id' => $this -> input -> getString('user_id'),
                'pm_id' => $this -> input -> getInt('pm_id', 0),
                'subject' => $this -> input -> getString('subject', ''),
                'body' => $this -> input -> getString('body', ''),
                'current_pm_id' => $this -> input -> getInt('current_pm_id', 0),
                'pm_connection_type_id' => $this -> input -> getInt('pm_connection_type_id', 2)
            ]
        );
        $model -> setState($state);
        
    }
    public function redirect(){}
}