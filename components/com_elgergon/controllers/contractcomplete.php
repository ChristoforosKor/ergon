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
class ElgergonControllerContractComplete extends JControllerBase
{
    private $redirect;
    public function execute() 
    {
        $app = JFactory::getApplication();
        $input = $this->getInput();
        $idProject = $input->getString('idProject', 0);
        $idStep = $input->get('idStep',0);
        $projectstate = JTable::getInstance('projectsstates', 'Table');
        if($idProject > 0)
        {
          
           $idFileType = '';
           switch($idStep)
           {
               case 90 :
                   $res = $projectstate->load(array('idProject'=>$idProject, 'idProjectStep'=>$idStep));
                   if($res)
                   {
                        $projectstate->idProjectStepState = 3;
                        $projectstate->store();
                        $res = $projectstate->load(array('idProject'=>$idProject, 'idProjectStep'=>12));
                        if($res === true)
                        {
                            $projectstate->idProjectStepState = 1;
                        }
                        else
                        {
                            $projectstate->id = null;
                            $projectstate->idProjectStepState = 1;
                            $projectstate->idProjectState = 13;
                            $projectstate->idProjectStep = 12;
                            $projectstate->idProject = $idProject;
                            $projectstate->stateRecordedDate = date('Y-m-d');
                            $projectstate->stateDate = $projectstate->stateRecordedDate;
                            $projectstate->stateComments = '';
                        }                       
                        $projectstate->store();
                        $this->redirect = JRoute::_('index.php?option=com_elgergon&Itemid=113&view=project&id=' . $idProject . '#projectSteps', false);
                   }
                   break;
               case 100 :
                   $idFileType = 2;
                   break;
           } 
        }
        

    }
    
    public function redirect() 
    {
        if ($this->redirect != '' ) 
        {
             CommonUtils::redirect($this->redirect);
        }
    }
}
?>
