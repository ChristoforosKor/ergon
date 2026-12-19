<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/models/salarytable.php';
 require_once JPATH_COMPONENT_SITE . '/views/salarytable/view.html.php';
 
 /**
  * elgergon controller that saves photos.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerSalaryTable extends JControllerBase{

    public function execute() {
        $weekStart = $this->input->getString('weekstart', '');
        $implementationYear = $this->input->getInt('impyear', -1);
        if($weekStart === '' || $implementationYear < 0):
        
            JFactory::getApplication()->enqueueMessage(Jtext::_('COM_ELGERGON_ERROR_NO_IMPLEMENTATION_WEEK'), 'warning');
            JFactory::getApplication()->redirect('index.php?option=com_elgergon&view=personnelsalaries&Itemid=120');
        endif;
        $state = new JRegistry();
        $state->set('weekStart', $weekStart);
        $state->set('implementationYear', $implementationYear);
        $model = new ElgergonModelSalaryTable();
        $model->setState($state);
        $paths = new   SplPriorityQueue();
        $paths->insert(JPATH_COMPONENT_SITE . '/layouts', 'normal');
        $view = new elgergonViewSalaryTable($model);
        $view->setPaths($paths);
        $view->setLayout('salarytable');
        echo $view->render();
    }

    public function redirect(){}
}
