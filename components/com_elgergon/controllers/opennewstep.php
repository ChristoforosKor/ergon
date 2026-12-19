<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 

 /**
  * elgergon controller that saves customers's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerOpenNewStep extends JControllerBase
{
    
    public function execute() 
    {
		$table = JTable::getInstance('ProjectsStates','Table');
		$idProjectProjectState = $this->input->getInt('idProjectState',0);
		$idProject = $this->input->getInt('id', 0);
		$table->load($idProjectProjectState);
		$table->idProjectStepState = 3;
		$table->store();
		$table->id = null;
		$table->idProjectStepState = 1;
        $table->idProjectState =  13;
		$table->idProjectStep = 90;
		$table->store();
		JFactory::getApplication()->redirect("index.php?option=com_elgergon&Itemid=113&lang=el&view=project&id=$idProject&idProjectState=$idProjectProjectState#projectSteps");
    }
    
}

