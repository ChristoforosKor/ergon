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
class ElgergonControllerContractMakeFile extends JControllerBase
{
    private $redirect;
    public function execute() 
    {
       // $app = JFactory::getApplication();
        $input = $this->getInput();
        $idProject = $input->getString('idProject', 0);
        $idStep = $input->get('idStep',0);
        if($idProject > 0)
        {
          
           $idFileType = '';
           switch($idStep)
           {
               case 90 :
                   $idFileType = 1;
                   break;
               case 100 :
                   $idFileType = 2;
                   break;
           }
           $state = new JRegistry( [ 'idProject'=>$idProject, 'idFileType'=>$idFileType, 'idProjectState' => $input -> getInt('idProjectState', 0) ] );
           require_once JPATH_COMPONENT_SITE . '/models/contractmakefile.php';
           $modelClass = 'ElgergonModelContractMakefile';
           $model = new $modelClass();  
           $model->setState($state);
           $this->redirect = JRoute::_('index.php?option=com_elgergon&Itemid=113&view=contracts&idProject=' . $state->get('idProject') . '&idStep=' . $idStep, false);
 
        }
        else
        {
           $this->redirect = JRoute::_('index.php?view=project&Itemid=113&&id=' . $idProject . '#projectSteps');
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