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

class ElgergonControllerSendProposalSend extends JControllerBase
{
     public function execute() 
     {
        $state = new jRegistry( $this -> input);
        require_once JPATH_SITE . '/components/com_elgergon/models/' . $this -> input -> get('basicData', null, 'ARRAY')['model']  . '.php';
        $modelClass = Utils::COMPONENT_NAME . 'Model' . $this -> input -> get('basicData', null, 'ARRAY')['model'];
        $model = new $modelClass($state);  
        $state -> set (
            'sendData', [
                'email' => $this -> input -> getString('email', ''),
                'subject' => $this -> input -> getString('subject', ''),
                'body' => $this -> input -> getString('body', ''),
                'proposal_id' => $this -> input -> getInt('proposal_id', 0),
                'sender_mail_id' => $this -> input -> getInt('sender_mail_id', 0)
            ]
        );
        $model -> setState($state);            
        $this -> state = $model -> getState();
    }
    public function redirect()
    {
        JFactory::getApplication() ->redirect('index.php?option=com_elgergon&Itemid=113&lang=el&view=proposals&idProjectState=' . $this -> state -> get('idProjectState') . '&idProject=' . $this -> state -> get('idProject') . '&idStep=47');
    }
}