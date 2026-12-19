<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/controllers/itemcontrollerview.php';
 
 /**
  * elgergon controller that saves customers's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerJSONProxy  extends JControllerBase{ 
     

    public function execute() {
        $data = $this->input->get('data', array(), 'ARRAY');
        $state = new JRegistry();
        if(count($data) >0)
        {
            foreach($data as $key=>$value)
            {
                $state->set($key, $value);
            }
        }
        try
        {
            $model =$this->input->getWord('model');
            $filem = JPATH_COMPONENT_SITE . '/models/' . $model . '.php';
            if(!file_exists($filem)) return;
            require $filem;
            $modelClass = Utils::COMPONENT_NAME . 'Model' . $model;
            $modelInstance = new $modelClass();  
            $modelInstance->setState($state);
            $results = $modelInstance->getState();
            echo new JResponseJson($results);
        }
        catch(Exception $e)
        {
            echo new JResponseJson($e);
        }
    }
    public function redirect(){}
}
?>
