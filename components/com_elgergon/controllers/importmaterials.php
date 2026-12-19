<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE. '/models/importmaterials.php';
 require_once JPATH_COMPONENT_SITE. '/views/importmaterials/view.json.php';
 /**
  * elgergon controller that saves dry asphaltic's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerImportMaterials extends JControllerBase
{
    public function execute() 
    {
        $state = new jRegistry( $this -> input);       
        $modelClass = 'ElgErgonModelImportMaterials';
        $model = new $modelClass($state);  
        $state -> set ( 'materials', $this -> input -> files -> get('materials', null) );
        try {
            $model -> setState($state); 
            JFactory::getApplication() ->enqueueMessage( JText::_('COM_ELG_SUBMIT_SUCCESS'), 'success');
        } catch (Exception $ex) {
            JFactory::getApplication() ->enqueueMessage( $ex ->getMessage(), 'warning');
        }
        $paths = new   SplPriorityQueue();
        $paths -> insert(JPATH_COMPONENT_SITE . '/layouts', 'normal');
        $view = new elgergonViewImportMaterials($model, $paths);
        echo $view -> render();
    }
    
    public function redirect()
    {}
}
