<?php
 defined( '_JEXEC' ) or die( 'Restricted access' ); 
 /**
  * elgergon controller that saves project's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  */

class ElgergonControllerPMNoProjectList extends JControllerBase
{
     public function execute() 
     {
        $basicData = $this-> input -> get('basicData', null, 'ARRAY');
        require_once JPATH_SITE . '/components/com_elgergon/models/' . $basicData['model']  . '.php';
        require_once JPATH_COMPONENT . '/views/' . $basicData['view'] . '/view.' . $basicData['format'] . '.php';
        $paths = new   SplPriorityQueue();
        $paths -> insert(JPATH_COMPONENT_SITE . '/layouts', 'normal');
        $modelClass = Utils::COMPONENT_NAME . 'Model' . $basicData['model'];
        $viewClass = Utils::COMPONENT_NAME . 'View' . $basicData['view'];  
        $state =  new JRegistry($basicData);
        $state -> set (
            'sendData', [
                'sender_id' => $this -> input -> getInt('sender_id', 0),
                'reciever_id' => $this -> input -> getInt('reciever_id', 0),
                'send_date_from' => $this -> input -> getString('send_date_from', ''),
                'send_date_to' => $this -> input -> getString('send_date_to', ''),
                'is_read' => $this -> input -> getInt('is_read', 2),
                'limit' => $this -> input -> getInt('limit', 25),
                'offset' => $this -> input -> getInt('offset', 0)
            ]
        );               
        $model = new $modelClass();  
        $model -> setState($state);
        $view = new $viewClass($model, $paths);
        $view -> setLayout( $basicData['layout'] );
        $doc = JFactory::getDocument();
        $doc->addStyleSheet('media/' . $basicData['option'] . '/css/site.stylesheet.css');
        echo $view -> render();        
    }
    
    public function redirect(){}
}