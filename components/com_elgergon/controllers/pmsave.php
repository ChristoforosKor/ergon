<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 
 /**
  * elgergon controller that saves project's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  */

class ElgergonControllerPMSave extends JControllerBase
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
                'subject' => $this -> input -> getString('subject'),
                'body' => $this -> input -> getString('body'),
                'connection_id' => $this -> input -> getInt('connection_id', 0),
                'pm_connection_type_id' => $this -> input -> getInt('pm_connection_type_id', 2)
            ]
        );
        $model -> setState($state);            
        
    }
    public function redirect(){}
}