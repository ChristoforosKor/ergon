<?php
 defined( '_JEXEC' ) or die( 'Restricted access' ); 
 /**
  * elgergon controller that saves project's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  */

class ElgergonControllerPM extends JControllerBase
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