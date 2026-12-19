<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE. '/components/com_elgergon/models/uploadmaterials.php'; 
 require_once JPATH_COMPONENT_SITE . '/views/uploadmaterials/view.html.php';
 /**
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class  ElgergonControllerUploadMaterials extends JControllerBase
{
    public function execute() 
    {
        $state = new jRegistry( $this -> input);
        $modelClass = 'ElgErgonModelUploadMaterials';
        $model = new $modelClass($state);  
        $paths = new   SplPriorityQueue();
        $paths -> insert(JPATH_COMPONENT_SITE . '/layouts', 'normal');
        $view = new elgergonViewSalaryTable($model);
        $view -> setPaths($paths);
        $view -> setLayout('uploadmaterials');
        echo $view->render(); 
    }
}
