<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollerview.php';
 
 /**
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerStatsTziros extends ItemControllerView{
     
    
    public function execute()
    {
        $this->basicData['idProjectType'] = $this->input->getInt('idProjectType', 0);
        $this->basicData['year'] = $this->input->getInt('year', date('Y'));
       // $this->basicData['yearTo'] = $this->input->getString('yearTo', '');
        parent::execute();        
    }       

}
