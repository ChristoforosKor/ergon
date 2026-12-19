<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontroller.php';
 require_once JPATH_COMPONENT_SITE .'/views/materialsadmin/view.html.php';
 /**
  * Controller that saves job deal's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerMaterialsAdmin extends ItemController{
    public function execute() {
        $this -> basicData['sCode'] = $this -> input -> getString('sCode', '');
        $this -> model -> setState( new JRegistry($this -> basicData) );
         $this->paths = new   SplPriorityQueue();
        $this->paths->insert(JPATH_COMPONENT_SITE . '/layouts', 'normal');
        $doc = JFactory::getDocument();
        $doc->addStyleSheet('media/' . $this->basicData['option'] . '/css/site.stylesheet.css');
        $viewClass = Utils::COMPONENT_NAME . 'View' . $this->basicData['view'];
        parent::execute();
        $view = new $viewClass($this->model, $this->paths);
        $view->setLayout('materialsadmin');
        $view->basicData = $this->basicData;
        $this->view = $view;
        echo $this->view->render();
        //$this -> model -> getState();
    }
}

