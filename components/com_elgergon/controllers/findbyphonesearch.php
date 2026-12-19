<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */

 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerFindByPhoneSearch extends ItemControllerSave{
//     public function __construct($input = null, $app = null) {
//            parent::__construct($input, $app);
//            $this->submitedValues = array(
//            'telephone'=>array('STRING', '', array(),'customers'),
//        );
      
        
//    }
    
    public function execute() {
        parent::execute();
        $state = $this->model->getState();
        $data = $state->get('data', array());
        $cnt = count($data);
        if($cnt === 0)
            $this->redirectUrl= $this->commonUrl . "&view=customerprojectedit";
        else
            $this->redirectUrl= $this->commonUrl . "&view=project&id=" . $data[0]->idProject;
                
              
        
    }
    
    protected function setRedirect()
    {
        
    
    }
    
}
?>
